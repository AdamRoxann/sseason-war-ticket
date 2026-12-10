<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateTicketQr;
use App\Mail\KtpGateOpenBlast;
use App\Mail\TicketDeclinedReupload;
use App\Mail\TicketRejected;
use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\Setting;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use App\Services\ActivityLogger;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'users' => User::count(),
            'tickets_total'      => Ticket::whereNotIn('status', ['rejected'])->count(),
            'pending_validation' => Ticket::where('status', 'pending_validation')->count(),
            'issued'             => Ticket::where('status', 'issued')->count(),
            'checked_in'         => Ticket::where('status', 'checked_in')->count(),
            'rejected'           => Ticket::where('status', 'rejected')->count(),
            'hold'               => Ticket::where('status', 'hold')->count(),
            'resi_diterima'      => Ticket::whereIn('status', ['pending_validation', 'issued', 'checked_in', 'rejected', 'hold'])->count(),
        ];

        $recentTickets = Ticket::with(['user', 'category', 'event'])->latest()->limit(10)->get();

        $wristbandStats = DB::table('ticket_categories as tc')
            ->leftJoin('tickets as t', function ($join) {
                $join->on('t.ticket_category_id', '=', 'tc.id')
                     ->whereIn('t.status', ['issued', 'checked_in']);
            })
            ->leftJoin('wristbands as w', 'w.ticket_id', '=', 't.id')
            ->select('tc.id', 'tc.name', 'tc.calling',
                DB::raw('COUNT(DISTINCT t.id) as ticket_count'),
                DB::raw('COUNT(DISTINCT w.id) as linked_count'))
            ->groupBy('tc.id', 'tc.name', 'tc.calling')
            ->orderBy('tc.id')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentTickets', 'wristbandStats'));
    }

    public function users(Request $request)
    {
        $users = User::withCount('tickets')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q')->toString();
                $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%")
                    ->orWhere('nik', 'like', "%{$term}%"));
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $status = $request->input('status');
                if ($status === 'none') {
                    $query->whereNull('ktp_status');
                } else {
                    $query->where('ktp_status', $status);
                }
            })
            ->orderBy('is_admin', 'asc')->latest()->paginate(25)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users'],
            'phone'    => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
            'is_admin' => ['nullable', 'boolean'],
        ]);

        $data['password'] = bcrypt($data['password']);
        $data['is_admin'] = $request->boolean('is_admin');

        $user = User::create($data);

        ActivityLogger::log('user_created', 'Created ' . ($data['is_admin'] ? 'admin' : 'user') . ' account for ' . $user->name . ' (' . $user->email . ')', $user, [
            'email'    => $user->email,
            'is_admin' => $user->is_admin,
        ]);

        return back()->with('success', 'Akun ' . ($user->is_admin ? 'admin' : 'user') . ' untuk ' . $user->name . ' berhasil dibuat.');
    }

    public function getKtpStatus(User $user)
    {
        return response()->json(['ktp_status' => $user->ktp_status]);
    }

    public function updateKtpStatus(Request $request, User $user)
    {
        $data = $request->validate(['status' => ['required', 'in:verified,adjusted,unverified']]);
        $user->update(['ktp_status' => $data['status']]);
        ActivityLogger::log('ktp_status_updated', "KTP status for {$user->name} ({$user->email}) set to {$data['status']}", $user, ['status' => $data['status']]);
        return response()->json(['success' => true, 'status' => $data['status']]);
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function destroyUser(User $user)
    {
        $canDelete = ['admin@admin.com', 'audreychantal308@gmail.com', 'rezaalsabili2241@gmail.com', 'adelaoktavina01@gmail.com', 'amandasalsabillah08@gmail.com'];
        abort_unless(in_array(auth()->user()->email, $canDelete), 403);
        abort_if($user->email === 'admin@admin.com', 403);

        if ($user->id_proof_path) {
            Storage::disk('public')->delete($user->id_proof_path);
        }

        ActivityLogger::log('user_deleted', 'Deleted user ' . $user->name . ' (' . $user->email . ')', null, [
            'email'    => $user->email,
            'is_admin' => $user->is_admin,
        ]);

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'Akun ' . $user->name . ' berhasil dihapus.');
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone'    => ['nullable', 'string', 'max:30'],
            'nik'      => ['nullable', 'digits:16', Rule::unique('users')->ignore($user->id)],
            'is_admin' => ['nullable', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $changes = [];
        $nameChanged = $user->name !== $data['name'];
        if ($nameChanged) $changes[] = 'name';
        if ($user->email !== $data['email']) $changes[] = 'email';
        $nikChanged = $user->nik !== ($data['nik'] ?? null);
        if ($nikChanged) $changes[] = 'nik';

        $user->name     = $data['name'];
        $user->email    = $data['email'];
        $user->phone    = $data['phone'] ?? null;
        $user->nik      = $data['nik'] ?? null;
        $user->is_admin = $request->boolean('is_admin');

        if ($nikChanged || $nameChanged) {
            $user->ktp_status = 'adjusted';
        }

        if (!empty($data['password'])) {
            $user->password = bcrypt($data['password']);
            $changes[] = 'password';
        }

        $user->save();

        ActivityLogger::log('user_updated', 'Updated user ' . $user->name . ' (' . $user->email . ')' . (count($changes) ? ' — changed: ' . implode(', ', $changes) : ''), $user, [
            'email'    => $user->email,
            'is_admin' => $user->is_admin,
            'changed'  => $changes,
        ]);

        $from = $request->input('_from');
        $redirect = ($from && str_starts_with($from, '/admin/tickets')) ? $from : route('admin.users');
        return redirect($redirect)->with('success', 'Akun ' . $user->name . ' berhasil diperbarui.');
    }

    public function tickets(Request $request)
    {
        $tickets = Ticket::with(['user', 'event', 'category', 'wristband'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q')->toString();
                $query->where(fn ($q) => $q->where('public_code', 'like', "%{$term}%")
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('ktp_status'), function ($q) use ($request) {
                $ktp = $request->input('ktp_status');
                if ($ktp === 'pending') {
                    $q->whereHas('user', fn ($u) => $u->whereNull('ktp_status'));
                } else {
                    $q->whereHas('user', fn ($u) => $u->where('ktp_status', $ktp));
                }
            })
            ->when($request->input('sort') === 'oldest',             fn ($q) => $q->oldest())
            ->when($request->input('sort') === 'updated',            fn ($q) => $q->latest('updated_at'))
            ->when($request->input('sort') === 'wristband_linked',   fn ($q) => $q->orderByRaw('EXISTS (SELECT 1 FROM wristbands WHERE wristbands.ticket_id = tickets.id AND wristbands.ticket_id IS NOT NULL) DESC, tickets.created_at DESC'))
            ->when($request->input('sort') === 'wristband_unlinked', fn ($q) => $q->orderByRaw('EXISTS (SELECT 1 FROM wristbands WHERE wristbands.ticket_id = tickets.id AND wristbands.ticket_id IS NOT NULL) ASC, tickets.created_at DESC'))
            ->when(!in_array($request->input('sort'), ['oldest','updated','wristband_linked','wristband_unlinked']), fn ($q) => $q->latest())
            ->paginate(25)->withQueryString();

        return view('admin.tickets', compact('tickets'));
    }

    public function validateTicket(Ticket $ticket)
    {
        abort_unless(in_array($ticket->status, ['pending_validation', 'hold', 'rejected']), 422);

        // Re-validating a rejected ticket: restore the sold count that was decremented on rejection
        if ($ticket->status === 'rejected') {
            DB::table('ticket_categories')
                ->where('id', $ticket->ticket_category_id)
                ->increment('sold');
        }

        $ticket->load(['user', 'category']);

        $cat = $ticket->category;
        if ($cat && $cat->issued_limit !== null) {
            $issuedCount = $cat->tickets()->where('status', 'issued')->count();
            if ($issuedCount >= $cat->issued_limit) {
                $msg = "Issued limit ({$cat->issued_limit}) already reached for {$cat->name}. Cannot validate.";
            }
        }
        if (isset($msg)) {
            if (request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->withErrors(['ticket' => $msg]);
        }

        $ticket->update(['status' => 'issued']);
        GenerateTicketQr::dispatch($ticket);

        ActivityLogger::log('ticket_validated', "Validated ticket for {$ticket->user?->name} ({$ticket->user?->email}) — {$ticket->category?->name}", $ticket, [
            'ticket_code' => $ticket->public_code,
            'user_email'  => $ticket->user?->email,
            'category'    => $ticket->category?->name,
        ]);

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'status' => 'issued', 'message' => "Ticket {$ticket->public_code} validated."]);
        }
        return back()->with('success', "Ticket {$ticket->public_code} validated. QR code and confirmation email will be sent shortly.");
    }

    public function rejectTicket(Ticket $ticket)
    {
        abort_unless(in_array($ticket->status, ['pending_validation', 'hold']), 422);

        $ticket->load(['user', 'event', 'category']);

        DB::transaction(function () use ($ticket) {
            DB::table('ticket_categories')
                ->where('id', $ticket->ticket_category_id)
                ->where('sold', '>', 0)
                ->decrement('sold');

            $ticket->update(['status' => 'rejected']);
        });

        ActivityLogger::log('ticket_rejected', "Rejected ticket for {$ticket->user?->name} ({$ticket->user?->email}) — {$ticket->category?->name}", $ticket, [
            'ticket_code' => $ticket->public_code,
            'user_email'  => $ticket->user?->email,
            'category'    => $ticket->category?->name,
        ]);

        $event = Event::where('is_active', true)->first();
        $stillAvailable = $event
            ? $event->categories()->where('is_active', true)->whereColumn('sold', '<', 'quota')
                ->where(fn ($q) => $q->whereNull('issued_limit')->orWhereColumn('sold', '<', 'issued_limit'))
                ->exists()
            : false;

        if ($stillAvailable) {
            Mail::to($ticket->user->email)->queue(new TicketRejected($ticket));
        }

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'status' => 'rejected', 'message' => "Ticket {$ticket->public_code} rejected."]);
        }
        return back()->with('success', "Ticket {$ticket->public_code} rejected." . ($stillAvailable ? ' Rejection email sent.' : ' No email sent (sold out).'));
    }

    public function holdTicket(Ticket $ticket)
    {
        // Re-holding a rejected ticket: restore the sold count decremented on rejection
        if ($ticket->status === 'rejected') {
            DB::table('ticket_categories')
                ->where('id', $ticket->ticket_category_id)
                ->increment('sold');
        }

        $ticket->update(['status' => 'hold']);

        ActivityLogger::log('ticket_hold', "Ticket {$ticket->public_code} set to Hold for {$ticket->user?->name} ({$ticket->user?->email})", $ticket, [
            'ticket_code' => $ticket->public_code,
            'user_email'  => $ticket->user?->email,
        ]);

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'status' => 'hold', 'message' => "Ticket {$ticket->public_code} moved to Hold."]);
        }
        return back()->with('success', "Ticket {$ticket->public_code} moved to Hold.");
    }

    public function ticketStatus(Ticket $ticket)
    {
        return response()->json(['status' => $ticket->status]);
    }

    public function unlinkTicket(Ticket $ticket)
    {
        $ticket->load(['user', 'category', 'wristband']);

        DB::transaction(function () use ($ticket) {
            // Sold count was decremented on rejection already; only decrement for active statuses
            if (!in_array($ticket->status, ['rejected'])) {
                DB::table('ticket_categories')
                    ->where('id', $ticket->ticket_category_id)
                    ->where('sold', '>', 0)
                    ->decrement('sold');
            }

            if ($ticket->wristband) {
                $ticket->wristband->update(['ticket_id' => null, 'user_id' => null, 'linked_at' => null]);
            }

            $ticket->delete();
        });

        ActivityLogger::log('ticket_unlinked', "Ticket {$ticket->public_code} unlinked from {$ticket->user?->name} ({$ticket->user?->email}) — {$ticket->category?->name}", $ticket, [
            'ticket_code' => $ticket->public_code,
            'user_email'  => $ticket->user?->email,
            'status_was'  => $ticket->status,
        ]);

        return back()->with('success', "Ticket {$ticket->public_code} unlinked from {$ticket->user?->name}.");
    }

    public function declineReupload(Request $request, Ticket $ticket)
    {
        abort_unless(in_array($ticket->status, ['pending_validation', 'hold', 'rejected']), 422);
        $adminNote = $request->filled('admin_note') ? trim($request->input('admin_note')) : null;

        $ticket->load(['user', 'event', 'category']);

        $alreadyRejected = $ticket->status === 'rejected';

        DB::transaction(function () use ($ticket, $alreadyRejected) {
            // Skip decrement if already rejected — sold was decremented on first rejection
            if (!$alreadyRejected) {
                DB::table('ticket_categories')
                    ->where('id', $ticket->ticket_category_id)
                    ->where('sold', '>', 0)
                    ->decrement('sold');
            }

            $ticket->update(['status' => 'rejected']);
        });

        ActivityLogger::log('ticket_declined_reupload', "Declined (reupload) ticket for {$ticket->user?->name} ({$ticket->user?->email}) — {$ticket->category?->name}", $ticket, [
            'ticket_code' => $ticket->public_code,
            'user_email'  => $ticket->user?->email,
            'category'    => $ticket->category?->name,
        ]);

        Mail::to($ticket->user->email)->queue(new TicketDeclinedReupload($ticket, $adminNote));

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'status' => 'rejected', 'message' => "Reupload email sent to {$ticket->user->email}."]);
        }
        return back()->with('success', "Ticket {$ticket->public_code} declined. Reupload email sent to {$ticket->user->email}.");
    }

    public function searchUsers(Request $request)
    {
        $term = $request->string('q')->toString();
        if (strlen($term) < 2) {
            return response()->json([]);
        }
        $users = User::where(fn ($q) => $q->where('name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%"))
            ->orderBy('name')
            ->limit(10)
            ->get(['id', 'name', 'email']);

        return response()->json($users);
    }

    public function events()
    {
        $events = Event::withCount(['categories', 'tickets'])->latest()->paginate(20);
        return view('admin.events.index', compact('events'));
    }

    public function createEvent()
    {
        return view('admin.events.form', ['event' => new Event(), 'categories' => collect()]);
    }

    public function storeEvent(Request $request)
    {
        $data = $this->validateEvent($request);
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('floor_plan')) {
            $data['floor_plan_path'] = $request->file('floor_plan')->store('floor-plans', 'public');
        }
        $event = Event::create($data);
        if ($event->is_active) {
            Event::where('id', '!=', $event->id)->update(['is_active' => false]);
        }

        ActivityLogger::log('event_created', 'Created event "' . $event->name . '"', $event, ['name' => $event->name, 'is_active' => $event->is_active]);

        return redirect()->route('admin.events.edit', $event)->with('success', 'Event created. You can now configure its ticket tiers.');
    }

    public function editEvent(Event $event)
    {
        $event->load('categories');
        $categories = $event->categories()->orderBy('id')
            ->withCount(['tickets as issued_count' => fn ($q) => $q->where('status', 'issued')])
            ->get();
        return view('admin.events.form', ['event' => $event, 'categories' => $categories]);
    }

    public function updateEvent(Request $request, Event $event)
    {
        $data = $this->validateEvent($request);
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('floor_plan')) {
            if ($event->floor_plan_path) Storage::disk('public')->delete($event->floor_plan_path);
            $data['floor_plan_path'] = $request->file('floor_plan')->store('floor-plans', 'public');
        }
        $event->update($data);
        if ($event->is_active) {
            Event::where('id', '!=', $event->id)->update(['is_active' => false]);
        }

        ActivityLogger::log('event_updated', 'Updated event "' . $event->name . '"', $event, ['name' => $event->name, 'is_active' => $event->is_active]);

        return back()->with('success', 'Event settings updated.');
    }

    public function destroyEvent(Event $event)
    {
        if ($event->tickets()->exists() || $event->queueEntries()->exists()) {
            return back()->withErrors(['event' => 'This event has tickets or queue records and cannot be deleted. Deactivate it instead.']);
        }
        if ($event->floor_plan_path) Storage::disk('public')->delete($event->floor_plan_path);
        ActivityLogger::log('event_deleted', 'Deleted event "' . $event->name . '"', null, ['name' => $event->name, 'event_id' => $event->id]);
        $event->delete();
        return redirect()->route('admin.events')->with('success', 'Event deleted.');
    }

    public function storeCategory(Request $request, Event $event)
    {
        $data = $this->validateCategory($request, $event);
        $data['is_active'] = $request->boolean('is_active');
        $data['sold'] = 0;
        $category = $event->categories()->create($data);
        ActivityLogger::log('category_created', 'Created ticket tier "' . $category->name . '" for "' . $event->name . '" (quota: ' . $category->quota . ')', $category, [
            'event'    => $event->name,
            'name'     => $category->name,
            'quota'    => $category->quota,
            'type'     => $category->batch_type,
        ]);
        return back()->with('success', 'Ticket tier created.');
    }

    public function updateCategory(Request $request, Event $event, TicketCategory $category)
    {
        abort_unless($category->event_id === $event->id, 404);
        $data = $this->validateCategory($request, $event, $category);
        $data['is_active'] = $request->boolean('is_active');
        // Never let an edit reduce quota below tickets already issued.
        if ((int) $data['quota'] < $category->sold) {
            return back()->withErrors(['quota' => "Quota cannot be lower than {$category->sold} tickets already sold."])->withInput();
        }
        $category->update($data);
        ActivityLogger::log('category_updated', 'Updated ticket tier "' . $category->name . '" for "' . $event->name . '" (quota: ' . $category->quota . ')', $category, [
            'event' => $event->name,
            'name'  => $category->name,
            'quota' => $category->quota,
        ]);
        return back()->with('success', 'Ticket tier updated.');
    }

    public function destroyCategory(Event $event, TicketCategory $category)
    {
        abort_unless($category->event_id === $event->id, 404);
        if ($category->sold > 0 || $category->tickets()->exists()) {
            return back()->withErrors(['category' => 'This tier already has tickets. Deactivate it instead of deleting it.']);
        }
        ActivityLogger::log('category_deleted', 'Deleted ticket tier "' . $category->name . '" from "' . $event->name . '"', null, ['name' => $category->name, 'event' => $event->name, 'category_id' => $category->id]);
        $category->delete();
        return back()->with('success', 'Ticket tier deleted.');
    }

    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'venue' => ['nullable', 'string', 'max:255'],
            'event_starts_at' => ['nullable', 'date'],
            'registration_opens_at' => ['nullable', 'date'],
            'registration_closes_at' => ['nullable', 'date', 'after_or_equal:registration_opens_at'],
            'floor_plan' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    private function validateCategory(Request $request, Event $event, ?TicketCategory $category = null): array
    {
        return $request->validate([
            'name'         => ['required', 'string', 'max:100', Rule::unique('ticket_categories')->where('event_id', $event->id)->ignore($category?->id)],
            'calling'      => ['nullable', 'string', 'max:100'],
            'quota'        => ['required', 'integer', 'min:1', 'max:1000000'],
            'issued_limit' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'max_per_order'=> ['required', 'integer', 'in:1'],
            'display_color'=> ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'batch_type'   => ['required', 'string', 'in:normal,bazaar'],
        ]);
    }

    public function queueStats()
    {
        return response()->json([
            'waiting'  => DB::table('waiting_room_entries')->where('status', 'waiting')->count(),
            'admitted' => DB::table('waiting_room_entries')->where('status', 'admitted')->where('expires_at', '>', now())->count(),
            'total'    => DB::table('waiting_room_entries')->whereIn('status', ['waiting', 'admitted'])->count(),
        ]);
    }

    public function activityLogs(Request $request)
    {
        $logs = ActivityLog::with('user')
            ->when($request->filled('action'), fn ($q) => $q->where('action', $request->input('action')))
            ->when($request->filled('admin'), fn ($q) => $q->where('user_id', $request->input('admin')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = $request->string('q')->toString();
                $q->where('description', 'like', "%{$term}%");
            })
            ->latest()
            ->paginate(50)
            ->withQueryString();

        $admins = User::where('is_admin', true)->orderBy('name')->get(['id', 'name']);
        $actions = ActivityLog::distinct()->orderBy('action')->pluck('action');

        return view('admin.activity-logs', compact('logs', 'admins', 'actions'));
    }

    public function settings()
    {
        $settings = [
            'admin_wa_number'          => Setting::get('admin_wa_number', ''),
            'require_ktp_verification' => Setting::get('require_ktp_verification', '1'),
            'allow_ktp_reupload'       => Setting::get('allow_ktp_reupload', '1'),
        ];
        return view('admin.settings', compact('settings'));
    }

    public function blastKtpGateOpen(Request $request)
    {
        $preview = $request->boolean('preview');

        if ($preview) {
            $previewUser = $request->user();
            Mail::to('traceursdump4@gmail.com')->queue(new KtpGateOpenBlast($previewUser));
            return response()->json(['success' => true, 'count' => 0, 'preview' => true]);
        }

        $users = User::where('is_admin', false)
            ->where(function ($q) {
                $q->whereNull('ktp_status')->orWhere('ktp_status', 'unverified');
            })
            ->get();

        foreach ($users as $user) {
            Mail::to($user->email)->queue(new KtpGateOpenBlast($user));
        }

        ActivityLogger::log('blast_sent', "KTP gate open blast sent to {$users->count()} users");

        return response()->json(['success' => true, 'count' => $users->count()]);
    }

    public function toggleKtpReupload(Request $request)
    {
        $current = Setting::get('allow_ktp_reupload', '1');
        $new     = $current === '1' ? '0' : '1';
        Setting::set('allow_ktp_reupload', $new);
        ActivityLogger::log('settings_updated', 'KTP reupload toggled to ' . ($new === '1' ? 'ON' : 'OFF'));
        return response()->json(['enabled' => $new === '1']);
    }

    public function toggleKtpGate(Request $request)
    {
        $current = Setting::get('require_ktp_verification', '1');
        $new     = $current === '1' ? '0' : '1';
        Setting::set('require_ktp_verification', $new);
        ActivityLogger::log('settings_updated', 'KTP gate toggled to ' . ($new === '1' ? 'ON' : 'OFF'));
        return response()->json(['enabled' => $new === '1']);
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'admin_wa_number' => ['nullable', 'string', 'max:20'],
        ]);

        Setting::set('admin_wa_number', $data['admin_wa_number'] ?? null);

        ActivityLogger::log('settings_updated', 'Updated admin settings', null, ['admin_wa_number' => $data['admin_wa_number'] ?? null]);

        return back()->with('success', 'Settings saved.');
    }

    public function manualRegisterAttendee(Request $request)
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['nullable', 'email', 'max:255', 'unique:users'],
            'nik'         => ['nullable', 'digits:16'],
            'category_id' => ['required', 'exists:ticket_categories,id'],
            'ktp_image'   => ['nullable', 'string'],
        ]);

        $email = $request->email ?: 'manual_' . Str::random(12) . '@sseason.local';

        $idProofPath = null;
        if ($request->ktp_image) {
            $base64 = preg_replace('/^data:image\/\w+;base64,/', '', $request->ktp_image);
            $data   = base64_decode($base64);
            if ($data) {
                $filename    = 'ktp/manual_' . Str::random(16) . '.jpg';
                Storage::disk('public')->put($filename, $data);
                $idProofPath = $filename;
            }
        }

        $category = TicketCategory::findOrFail($request->category_id);
        $event    = Event::where('is_active', true)->first();

        $user = User::create([
            'name'          => $request->name,
            'email'         => $email,
            'password'      => Hash::make(Str::random(24)),
            'nik'           => $request->nik ?: null,
            'id_proof_path' => $idProofPath,
            'ktp_status'    => $idProofPath ? 'verified' : null,
        ]);

        $ticket = Ticket::create([
            'event_id'           => $event->id,
            'ticket_category_id' => $category->id,
            'user_id'            => $user->id,
            'public_code'        => (string) Str::uuid(),
            'status'             => 'issued',
            'registration_type'  => 'normal',
        ]);

        ActivityLogger::log('manual_register', "Manual registration: {$user->name} — {$category->name}", $ticket, [
            'email'    => $email,
            'category' => $category->name,
        ]);

        $qrResult = (new Builder(
            writer: new PngWriter(),
            data: $ticket->public_code,
            size: 300,
            margin: 10,
        ))->build();

        $qrDataUri = 'data:image/png;base64,' . base64_encode($qrResult->getString());

        return response()->json([
            'success'     => true,
            'ticket_code' => $ticket->public_code,
            'user'        => $user->name,
            'email'       => $user->email,
            'category'    => $category->full_label,
            'qr_data_uri' => $qrDataUri,
        ]);
    }
}
