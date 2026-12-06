<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use App\Models\Ticket;
use App\Models\TicketCheckin;
use App\Models\User;
use App\Models\Wristband;
use Illuminate\Http\Request;

class GateController extends Controller
{
    public function index()
    {
        return view('admin.gate');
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

    public function scan(Request $request)
    {
        $request->validate([
            'wristband_qr' => ['required', 'string'],
            'direction'    => ['required', 'in:in,out'],
        ]);

        $wristband = Wristband::with(['ticket.user', 'ticket.category'])->where('qr_code', $request->wristband_qr)->first();

        if (!$wristband || !$wristband->ticket_id) {
            return response()->json(['success' => false, 'message' => 'Wristband tidak ditemukan atau belum terhubung ke tiket.'], 404);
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
