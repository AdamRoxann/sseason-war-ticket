<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketCheckin;
use App\Models\User;
use App\Models\Wristband;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class GateController extends Controller
{
    public function index()
    {
        $categories = TicketCategory::orderBy('id')->get(['id', 'name', 'calling']);
        return view('admin.gate', compact('categories'));
    }

    public function checkinCount()
    {
        $total = TicketCheckin::where('direction', 'in')
            ->whereDate('created_at', today())
            ->count();

        $byTier = TicketCheckin::where('ticket_checkins.direction', 'in')
            ->whereDate('ticket_checkins.created_at', today())
            ->join('tickets', 'ticket_checkins.ticket_id', '=', 'tickets.id')
            ->join('ticket_categories', 'tickets.ticket_category_id', '=', 'ticket_categories.id')
            ->selectRaw('ticket_categories.name, ticket_categories.calling, COUNT(*) as count')
            ->groupBy('ticket_categories.id', 'ticket_categories.name', 'ticket_categories.calling')
            ->get();

        return response()->json(['total' => $total, 'by_tier' => $byTier]);
    }

    public function walkinCheckIn(Request $request)
    {
        $request->validate([
            'wristband_qr' => ['required', 'string'],
            'category_id'  => ['required', 'exists:ticket_categories,id'],
            'name'         => ['nullable', 'string', 'max:128'],
        ]);

        $qr       = trim($request->wristband_qr);
        $name     = trim($request->name) ?: 'Walk-in';
        $event    = Event::where('is_active', true)->first();
        $category = TicketCategory::findOrFail($request->category_id);

        $user = User::create([
            'email'    => 'walkin_' . $qr . '@sseason.local',
            'name'     => $name,
            'password' => Hash::make(Str::random(24)),
        ]);

        $ticket = Ticket::create([
            'event_id'           => $event->id,
            'ticket_category_id' => $category->id,
            'user_id'            => $user->id,
            'public_code'        => (string) Str::uuid(),
            'status'             => 'checked_in',
            'registration_type'  => 'normal',
        ]);

        $wristband = Wristband::updateOrCreate(
            ['qr_code' => $qr],
            ['ticket_id' => $ticket->id, 'user_id' => $user->id, 'linked_at' => now()]
        );

        TicketCheckin::create([
            'ticket_id'    => $ticket->id,
            'wristband_id' => $wristband->id,
            'direction'    => 'in',
            'scanned_by'   => auth()->id(),
        ]);

        ActivityLogger::log('gate_walkin', "Walk-in check-in: {$name} — {$category->name}", $ticket, ['wristband_qr' => $qr]);

        $total = TicketCheckin::where('direction', 'in')->whereDate('created_at', today())->count();

        return response()->json([
            'success'       => true,
            'message'       => 'Walk-in check-in berhasil!',
            'user'          => $name,
            'category'      => $category->full_label,
            'checkin_count' => $total,
        ]);
    }

    public function search(Request $request)
    {
        $request->validate(['query' => ['required', 'string', 'min:2']]);
        $q = trim($request->query('query'));

        $user = User::where('email', $q)
            ->orWhere('nik', $q)
            ->orWhere('name', 'like', '%' . $q . '%')
            ->first();

        if (!$user) {
            return response()->json(['found' => false, 'message' => 'Tidak ditemukan.']);
        }

        $ticket = Ticket::with('category')
            ->where('user_id', $user->id)
            ->whereIn('status', ['issued', 'checked_in'])
            ->latest()
            ->first();

        $wristband = $ticket ? Wristband::where('ticket_id', $ticket->id)->first() : null;
        $lastCheckin = $ticket ? TicketCheckin::where('ticket_id', $ticket->id)->latest()->first() : null;

        return response()->json([
            'found'           => true,
            'user'            => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'nik' => $user->nik],
            'ticket'          => $ticket ? [
                'id'       => $ticket->id,
                'code'     => $ticket->public_code,
                'status'   => $ticket->status,
                'category' => $ticket->category?->full_label,
                'has_qr'   => !empty($ticket->qr_path),
            ] : null,
            'wristband'       => $wristband ? ['qr_code' => $wristband->qr_code] : null,
            'last_direction'  => $lastCheckin?->direction,
            'last_checkin_at' => $lastCheckin?->created_at->timezone('Asia/Jakarta')->format('H:i:s'),
        ]);
    }

    public function manualCheckIn(Request $request)
    {
        $request->validate([
            'ticket_id' => ['required', 'exists:tickets,id'],
            'direction' => ['required', 'in:in,out'],
        ]);

        $ticket = Ticket::with(['user', 'category'])->findOrFail($request->ticket_id);

        if (!in_array($ticket->status, ['issued', 'checked_in'])) {
            return response()->json(['success' => false, 'message' => "Tiket berstatus '{$ticket->status}', tidak dapat masuk."], 422);
        }

        $last = TicketCheckin::where('ticket_id', $ticket->id)->latest()->first();

        if ($request->direction === 'in' && $last && $last->direction === 'in') {
            return response()->json([
                'success'  => false,
                'blocked'  => true,
                'message'  => 'Sudah ada di dalam — belum checkout.',
                'last_in'  => $last->created_at->timezone('Asia/Jakarta')->format('H:i:s'),
            ], 422);
        }

        if ($request->direction === 'out' && (!$last || $last->direction === 'out')) {
            return response()->json(['success' => false, 'message' => 'Belum check-in, tidak bisa checkout.'], 422);
        }

        TicketCheckin::create([
            'ticket_id'    => $ticket->id,
            'wristband_id' => null,
            'direction'    => $request->direction,
            'scanned_by'   => auth()->id(),
        ]);

        if ($request->direction === 'in') {
            $ticket->update(['status' => 'checked_in']);
        }

        ActivityLogger::log('gate_manual_' . $request->direction, "Manual gate {$request->direction}: {$ticket->user?->name} ({$ticket->user?->email})", $ticket);

        return response()->json([
            'success'   => true,
            'direction' => $request->direction,
            'message'   => $request->direction === 'in' ? 'Check-in berhasil!' : 'Check-out berhasil!',
            'user'      => $ticket->user?->name,
            'email'     => $ticket->user?->email,
            'category'  => $ticket->category?->full_label,
        ]);
    }

    public function checkWristband(Request $request)
    {
        $qr = trim($request->query('qr', ''));
        if (!$qr) {
            return response()->json(['found' => false, 'message' => 'QR tidak boleh kosong.']);
        }

        $wristband = Wristband::with(['ticket.user', 'ticket.category'])->where('qr_code', $qr)->first();

        if (!$wristband) {
            return response()->json(['found' => false, 'message' => 'Wristband tidak ditemukan.']);
        }

        if (!$wristband->ticket_id || !$wristband->ticket) {
            return response()->json(['found' => true, 'linked' => false, 'message' => 'Wristband belum terhubung ke tiket.']);
        }

        $ticket      = $wristband->ticket;
        $user        = $ticket->user;
        $lastCheckin = TicketCheckin::where('ticket_id', $ticket->id)->latest()->first();

        $state = !$lastCheckin ? 'Belum masuk'
            : ($lastCheckin->direction === 'in' ? 'Di dalam' : 'Sudah keluar');

        return response()->json([
            'found'       => true,
            'linked'      => true,
            'name'        => $user?->name,
            'email'       => $user?->email,
            'category'    => $ticket->category?->full_label,
            'ticket_code' => $ticket->public_code,
            'state'       => $state,
            'last_scan'   => $lastCheckin?->created_at->timezone('Asia/Jakarta')->format('H:i:s'),
        ]);
    }

    public function scan(Request $request)
    {
        $request->validate([
            'wristband_qr' => ['required', 'string'],
            'direction'    => ['required', 'in:in,out'],
        ]);

        $wristband = Wristband::with(['ticket.user', 'ticket.category'])->where('qr_code', $request->wristband_qr)->first();

        if (!$wristband || !$wristband->ticket_id) {
            return response()->json([
                'success'      => false,
                'unregistered' => true,
                'wristband_qr' => $request->wristband_qr,
                'message'      => 'Wristband belum terdaftar.',
            ]);
        }

        $ticket = $wristband->ticket;

        if (!in_array($ticket->status, ['issued', 'checked_in'])) {
            return response()->json(['success' => false, 'message' => "Tiket berstatus '{$ticket->status}', tidak dapat masuk."], 422);
        }

        // Get last checkin record
        $last = TicketCheckin::where('ticket_id', $ticket->id)->latest()->first();

        if ($request->direction === 'in') {
            if ($last && $last->direction === 'in') {
                return response()->json([
                    'success'   => false,
                    'blocked'   => true,
                    'message'   => 'Sudah ada di dalam — belum checkout.',
                    'user'      => $ticket->user?->name,
                    'email'     => $ticket->user?->email,
                    'category'  => $ticket->category?->full_label,
                    'last_in'   => $last->created_at->timezone('Asia/Jakarta')->format('H:i:s'),
                ], 422);
            }
        } else {
            if (!$last || $last->direction === 'out') {
                return response()->json(['success' => false, 'message' => 'Belum check-in, tidak bisa checkout.'], 422);
            }
        }

        TicketCheckin::create([
            'ticket_id'    => $ticket->id,
            'wristband_id' => $wristband->id,
            'direction'    => $request->direction,
            'scanned_by'   => auth()->id(),
        ]);

        if ($request->direction === 'in') {
            $ticket->update(['status' => 'checked_in']);
        }

        ActivityLogger::log('gate_' . $request->direction, "Gate {$request->direction}: {$ticket->user?->name} ({$ticket->user?->email})", $ticket, ['wristband' => $request->wristband_qr]);

        return response()->json([
            'success'   => true,
            'direction' => $request->direction,
            'message'   => $request->direction === 'in' ? 'Check-in berhasil!' : 'Check-out berhasil!',
            'user'      => $ticket->user?->name,
            'email'     => $ticket->user?->email,
            'category'  => $ticket->category?->full_label,
        ]);
    }
}
