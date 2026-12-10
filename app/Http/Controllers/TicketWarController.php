<?php

namespace App\Http\Controllers;

use App\Models\BazaarCode;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\WaitingRoomEntry;
use App\Models\Setting;
use App\Services\ActivityLogger;
use App\Services\WaitingRoomService;
use App\Jobs\GenerateTicketQr;
use App\Mail\KtpReuploaded;
use App\Mail\TicketPendingValidation;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TicketWarController extends Controller
{
    private function event(): Event
    {
        return Event::where('is_active', true)->with('categories')->firstOrFail();
    }

    public function availability()
    {
        $event = Event::where('is_active', true)->first();
        $available = $event
            ? $event->categories()->where('is_active', true)->whereColumn('sold', '<', 'quota')
                ->where(fn ($q) => $q->whereNull('issued_limit')->orWhereColumn('sold', '<', 'issued_limit'))
                ->exists()
            : false;
        return response()->json(['available' => $available]);
    }

    public function home()
    {
        // Redirect logged-in users who already have an active ticket straight to their ticket page.
        if (auth()->check()) {
            $event = Event::where('is_active', true)->first();
            if ($event) {
                $existing = Ticket::where('event_id', $event->id)
                    ->where('user_id', auth()->id())
                    ->whereIn('status', ['pending_validation', 'issued', 'checked_in', 'hold'])
                    ->first();
                if ($existing) {
                    return redirect()->route('tickets.show', $existing)
                        ->with('already_registered', true);
                }
            }
        }

        $event = Event::where('is_active', true)->first();
        $hasBazaarTier = $event ? $event->categories()->where('is_active', true)->where('batch_type', 'bazaar')->exists() : false;
        $normalSoldOut = $event
            ? !$event->categories()->where('is_active', true)->where('batch_type', 'normal')->whereColumn('sold', '<', 'quota')
                ->where(fn ($q) => $q->whereNull('issued_limit')->orWhereColumn('sold', '<', 'issued_limit'))
                ->exists()
            : false;
        $userTicket = auth()->check()
            ? Ticket::where('user_id', auth()->id())->latest()->first()
            : null;

        return view('home', compact('event', 'hasBazaarTier', 'normalSoldOut', 'userTicket'));
    }

    public function show()
    {
        $event       = $this->event();
        $ktpGateOn        = Setting::get('require_ktp_verification', '1') === '1';
        $ktpReuploadOn    = Setting::get('allow_ktp_reupload', '1') === '1';
        return view('tickets.war', compact('event', 'ktpGateOn', 'ktpReuploadOn'));
    }

    public function enter(Request $request, WaitingRoomService $queue)
    {
        $event = $this->event();

        $existingTicket = Ticket::where('event_id', $event->id)->where('user_id', $request->user()->id)->first();

        if ($existingTicket && !in_array($existingTicket->status, ['rejected'])) {
            return redirect()->route('tickets.index')
                ->with('info', 'You already have a ticket for this event. Check My Tickets for the status.');
        }

        if (Setting::get('require_ktp_verification', '1') === '1' && !in_array($request->user()->ktp_status, ['verified', 'adjusted'])) {
            return redirect()->route('ticket-war')->with('ktp_not_verified', true);
        }
        if (Setting::get('allow_ktp_reupload', '1') === '1' && $request->user()->ktp_status === 'unverified') {
            return redirect()->route('ticket-war')->with('ktp_not_verified', true);
        }

        try {
            $entry = $queue->join($event, $request->user()->id, 'normal');
        } catch (ValidationException $exception) {
            return redirect()->route('ticket-war')->withErrors($exception->errors());
        }

        return redirect()->route('waiting-room.show', $entry);
    }

    public function enterManual(Request $request, WaitingRoomService $queue)
    {
        $event = $this->event();

        $existingTicket = Ticket::where('event_id', $event->id)->where('user_id', $request->user()->id)->first();

        if ($existingTicket && !in_array($existingTicket->status, ['rejected'])) {
            return redirect()->route('tickets.index')
                ->with('info', 'You already have a ticket for this event. Check My Tickets for the status.');
        }

        if (Setting::get('require_ktp_verification', '1') === '1' && !in_array($request->user()->ktp_status, ['verified', 'adjusted'])) {
            return redirect()->route('ticket-war')->with('ktp_not_verified', true);
        }
        if (Setting::get('allow_ktp_reupload', '1') === '1' && $request->user()->ktp_status === 'unverified') {
            return redirect()->route('ticket-war')->with('ktp_not_verified', true);
        }

        try {
            $entry = $queue->join($event, $request->user()->id, 'manual');
        } catch (ValidationException $exception) {
            return redirect()->route('home')->withErrors($exception->errors());
        }

        return redirect()->route('waiting-room.show', $entry);
    }

    public function waitingRoom(WaitingRoomEntry $entry, WaitingRoomService $queue)
    {
        abort_unless($entry->user_id === auth()->id(), 404);
        $status = $queue->status($entry);

        if (request()->expectsJson()) {
            return response()->json($status);
        }

        return view('tickets.waiting-room', compact('entry', 'status'));
    }

    public function status(WaitingRoomEntry $entry, WaitingRoomService $queue)
    {
        abort_unless($entry->user_id === auth()->id(), 404);
        return response()->json($queue->status($entry));
    }

    public function checkoutForm(WaitingRoomEntry $entry)
    {
        abort_unless($entry->user_id === auth()->id(), 404);

        $existingTicket = Ticket::where('event_id', $entry->event_id)->where('user_id', $entry->user_id)->first();
        if ($existingTicket && !in_array($existingTicket->status, ['rejected'])) {
            return redirect()->route('tickets.index')
                ->with('info', 'You already have a ticket for this event. Only one ticket is allowed per account.');
        }

        if ($entry->status !== 'admitted' || !$entry->expires_at || $entry->expires_at->isPast()) {
            return view('tickets.checkout-expired');
        }

        // Set a fresh checkout window each time the form is loaded.
        $checkoutMinutes = (int) config('ticketwar.checkout_minutes', 5);
        $entry->update(['checkout_expires_at' => now()->addMinutes($checkoutMinutes)]);
        $entry->refresh();

        $categories = $entry->event->categories()->where('is_active', true)->get();
        return view('tickets.checkout', compact('entry', 'categories'));
    }

    public function checkout(Request $request, WaitingRoomEntry $entry)
    {
        abort_unless($entry->user_id === $request->user()->id, 404);

        $rawCategoryId = $request->input('ticket_category_id');
        $category = $rawCategoryId ? TicketCategory::find($rawCategoryId) : null;
        $isBazaar = $entry->registration_type !== 'manual' && $category?->batch_type === 'bazaar';

        $rules = ['ticket_category_id' => ['required', 'integer', 'exists:ticket_categories,id']];
        if ($isBazaar) {
            $rules['bazaar_code'] = ['required', 'string', 'size:6'];
        } else {
            $rules['proof'] = ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:25600'];
        }
        $data = $request->validate($rules);

        if ($entry->status !== 'admitted' || !$entry->checkout_expires_at || $entry->checkout_expires_at->isPast()) {
            throw ValidationException::withMessages([
                'queue' => 'Your queue access has expired. Please return to the ticket page for assistance.',
            ]);
        }

        if ($isBazaar) {
            try {
            $ticket = DB::transaction(function () use ($entry, $data) {
                WaitingRoomEntry::whereKey($entry->id)->lockForUpdate()->firstOrFail();

                $existingTicket = Ticket::where('event_id', $entry->event_id)
                    ->where('user_id', $entry->user_id)->lockForUpdate()->first();

                if ($existingTicket && !in_array($existingTicket->status, ['rejected'])) {
                    throw ValidationException::withMessages([
                        'queue' => 'You already have a ticket for this event. Only one ticket is allowed per account.',
                    ]);
                }

                $code = BazaarCode::where('code', strtoupper($data['bazaar_code']))
                    ->where('event_id', $entry->event_id)
                    ->whereNull('ticket_id')
                    ->lockForUpdate()
                    ->first();

                if (!$code) {
                    throw ValidationException::withMessages([
                        'bazaar_code' => 'This access code is invalid or has already been used.',
                    ]);
                }

                if ($code->user_id && $code->user_id !== $entry->user_id) {
                    throw ValidationException::withMessages([
                        'bazaar_code' => 'This access code is assigned to a different account.',
                    ]);
                }

                $claimed = DB::table('ticket_categories')
                    ->where('id', $data['ticket_category_id'])
                    ->where('event_id', $entry->event_id)
                    ->where('is_active', true)
                    ->whereColumn('sold', '<', 'quota')
                    ->where(fn ($q) => $q->whereNull('issued_limit')->orWhereColumn('sold', '<', 'issued_limit'))
                    ->limit(1)
                    ->increment('sold');

                if (!$claimed) {
                    $cat = TicketCategory::find($data['ticket_category_id']);
                    if (!$cat || $cat->event_id !== $entry->event_id || !$cat->is_active) {
                        throw ValidationException::withMessages([
                            'ticket_category_id' => 'This ticket tier is not available.',
                        ]);
                    }
                    throw ValidationException::withMessages([
                        'ticket_category_id' => 'Sorry, this ticket tier is sold out. Please choose another tier.',
                    ]);
                }

                $cat = TicketCategory::find($data['ticket_category_id']);

                if ($existingTicket) {
                    $existingTicket->update([
                        'ticket_category_id'    => $cat->id,
                        'waiting_room_entry_id' => $entry->id,
                        'public_code'           => (string) Str::uuid(),
                        'qr_path'               => null,
                        'status'                => 'issued',
                        'registration_type'     => 'bazaar',
                        'bazaar_code_id'        => $code->id,
                        'checked_in_at'         => null,
                    ]);
                    $ticket = $existingTicket->fresh();
                } else {
                    $ticket = Ticket::create([
                        'event_id'              => $entry->event_id,
                        'ticket_category_id'    => $cat->id,
                        'user_id'               => $entry->user_id,
                        'waiting_room_entry_id' => $entry->id,
                        'public_code'           => (string) Str::uuid(),
                        'status'                => 'issued',
                        'registration_type'     => 'bazaar',
                        'bazaar_code_id'        => $code->id,
                    ]);
                }

                $code->update(['ticket_id' => $ticket->id]);
                $entry->update(['status' => 'completed']);

                return $ticket;
            }, 3);
            } catch (UniqueConstraintViolationException) {
                return redirect()->route('tickets.index')
                    ->with('info', 'Your ticket was already submitted. Check your tickets below.');
            }

            GenerateTicketQr::dispatch($ticket);

            return redirect()->route('tickets.show', $ticket)
                ->with('success', 'Your ticket has been issued! Your QR code is ready.');
        }

        // Normal / manual flow
        $proofPath = $request->file('proof')->store('ticket-proofs', 'public');

        try {
        $ticket = DB::transaction(function () use ($entry, $data, $proofPath) {
            WaitingRoomEntry::whereKey($entry->id)->lockForUpdate()->firstOrFail();

            $existingTicket = Ticket::where('event_id', $entry->event_id)
                ->where('user_id', $entry->user_id)->lockForUpdate()->first();

            if ($existingTicket && !in_array($existingTicket->status, ['rejected'])) {
                throw ValidationException::withMessages([
                    'queue' => 'You already have a ticket for this event. Only one ticket is allowed per account.',
                ]);
            }

            $claimed = DB::table('ticket_categories')
                ->where('id', $data['ticket_category_id'])
                ->where('event_id', $entry->event_id)
                ->where('is_active', true)
                ->whereColumn('sold', '<', 'quota')
                ->where(fn ($q) => $q->whereNull('issued_limit')->orWhereColumn('sold', '<', 'issued_limit'))
                ->limit(1)
                ->increment('sold');

            if (!$claimed) {
                $category = TicketCategory::find($data['ticket_category_id']);
                if (!$category || $category->event_id !== $entry->event_id || !$category->is_active) {
                    throw ValidationException::withMessages([
                        'ticket_category_id' => 'This ticket tier is not available.',
                    ]);
                }
                throw ValidationException::withMessages([
                    'ticket_category_id' => 'Sorry, this ticket tier is sold out. Please choose another tier.',
                ]);
            }

            $category = TicketCategory::find($data['ticket_category_id']);

            if ($existingTicket) {
                // Reuse the rejected ticket row to avoid unique constraint violation
                $existingTicket->update([
                    'ticket_category_id'    => $category->id,
                    'waiting_room_entry_id' => $entry->id,
                    'public_code'           => (string) Str::uuid(),
                    'proof_path'            => $proofPath,
                    'qr_path'               => null,
                    'status'                => 'pending_validation',
                    'registration_type'     => $entry->registration_type,
                    'checked_in_at'         => null,
                ]);
                $ticket = $existingTicket->fresh();
            } else {
                $ticket = Ticket::create([
                    'event_id'              => $entry->event_id,
                    'ticket_category_id'    => $category->id,
                    'user_id'               => $entry->user_id,
                    'waiting_room_entry_id' => $entry->id,
                    'public_code'           => (string) Str::uuid(),
                    'proof_path'            => $proofPath,
                    'status'                => 'pending_validation',
                    'registration_type'     => $entry->registration_type,
                ]);
            }

            $entry->update(['status' => 'completed']);

            return $ticket;
        }, 3);
        } catch (UniqueConstraintViolationException) {
            Storage::disk('public')->delete($proofPath);
            return redirect()->route('tickets.index')
                ->with('info', 'Your ticket was already submitted. Check your tickets below.');
        }

        Mail::to($ticket->user->email)->queue(new TicketPendingValidation($ticket->load(['user', 'event', 'category'])));

        return redirect()->route('tickets.show', $ticket)
            ->with('just_checked_out', true);
    }

    public function scanPage()
    {
        $categories = \App\Models\TicketCategory::orderBy('id')->get(['id', 'name', 'calling']);
        return view('tickets.scan', compact('categories'));
    }

    public function checkIn(Request $request)
    {
        $data = $request->validate([
            'qr_value' => ['required', 'string', 'max:2048'],
        ]);

        $rawValue = trim($data['qr_value']);
        $path = parse_url($rawValue, PHP_URL_PATH);
        $identifier = $path ? basename(rtrim($path, '/')) : $rawValue;

        $result = DB::transaction(function () use ($identifier) {
            $ticket = ctype_digit($identifier)
                ? Ticket::whereKey((int) $identifier)->lockForUpdate()->first()
                : Ticket::where('public_code', $identifier)->lockForUpdate()->first();

            if (!$ticket) {
                return ['state' => 'invalid'];
            }

            if ($ticket->checked_in_at || $ticket->status === 'checked_in') {
                return ['state' => 'already_checked_in', 'ticket_id' => $ticket->id];
            }

            if ($ticket->status !== 'issued') {
                return ['state' => 'invalid_status', 'ticket_id' => $ticket->id];
            }

            $ticket->update(['status' => 'checked_in', 'checked_in_at' => now()]);
            return ['state' => 'checked_in', 'ticket_id' => $ticket->id];
        }, 3);

        if (empty($result['ticket_id'])) {
            return response()->json([
                'result' => 'invalid',
                'message' => 'QR code is invalid or the ticket could not be found.',
            ], 404);
        }

        $ticket = Ticket::with(['event', 'category', 'user'])->findOrFail($result['ticket_id']);
        $ticketDetails = [
            'ticket_code' => $ticket->public_code,
            'attendee' => $ticket->user?->name ?? 'Unknown attendee',
            'event' => $ticket->event?->name,
            'category' => $ticket->category?->full_label,
            'ticket_status' => $ticket->status,
            'checked_in_at' => $ticket->checked_in_at?->timezone('Asia/Jakarta')->format('d M Y, H:i:s').' WIB',
        ];

        if ($result['state'] === 'already_checked_in') {
            return response()->json([
                'result' => 'already_checked_in',
                'message' => 'This ticket has already been used for check-in.',
                'ticket' => $ticketDetails,
            ], 409);
        }

        if ($result['state'] === 'invalid_status') {
            return response()->json([
                'result' => 'invalid',
                'message' => 'This ticket status does not allow check-in.',
                'ticket' => $ticketDetails,
            ], 422);
        }

        ActivityLogger::log('ticket_checked_in', "Checked in {$ticket->user?->name} ({$ticket->category?->name})", $ticket, [
            'ticket_code'  => $ticket->public_code,
            'attendee'     => $ticket->user?->name,
            'user_email'   => $ticket->user?->email,
            'category'     => $ticket->category?->name,
            'checked_in_at'=> $ticket->checked_in_at?->toIso8601String(),
        ]);

        return response()->json([
            'result' => 'checked_in',
            'message' => 'Valid ticket. Check-in successful.',
            'ticket' => $ticketDetails,
        ]);
    }

    public function myTickets()
    {
        $ticket = Ticket::where('user_id', auth()->id())->latest()->first();

        if ($ticket) {
            return redirect()->route('tickets.show', $ticket);
        }

        return redirect()->route('home');
    }

    public function ticket(Ticket $ticket)
    {
        abort_unless($ticket->user_id === auth()->id(), 404);
        $ticket->load(['event', 'category']);
        return view('tickets.show', compact('ticket'));
    }

    public function reuploadKtp(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'id_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:25600'],
            'nik'      => ['required', 'digits:16'],
        ]);

        $user = $request->user();

        if ($user->id_proof_path) {
            Storage::disk('public')->delete($user->id_proof_path);
        }

        $user->name          = $request->input('name');
        $user->id_proof_path = $request->file('id_proof')->store('user-id-proofs', 'public');
        $user->nik           = $request->input('nik');
        $user->ktp_status    = null;
        $user->save();

        ActivityLogger::log('ktp_reuploaded', "User {$user->name} ({$user->email}) re-uploaded KTP", $user, [
            'nik' => $user->nik,
        ]);

        Mail::to('traceursdump4@gmail.com')->queue(new KtpReuploaded($user));

        return response()->json(['success' => true]);
    }
}
