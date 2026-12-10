<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use App\Models\Ticket;
use App\Models\Wristband;
use Illuminate\Http\Request;

class WristbandController extends Controller
{
    public function index()
    {
        return view('admin.bazaar.wristband');
    }

    public function lookup(Request $request)
    {
        $request->validate(['ticket_code' => ['required', 'string']]);

        $raw = trim($request->ticket_code);
        $path = parse_url($raw, PHP_URL_PATH);
        $identifier = $path ? basename(rtrim($path, '/')) : $raw;

        $ticket = Ticket::with(['user', 'category'])
            ->when(ctype_digit($identifier),
                fn ($q) => $q->whereKey((int) $identifier),
                fn ($q) => $q->where('public_code', $identifier)
            )
            ->whereIn('status', ['issued', 'checked_in'])
            ->first();

        if (!$ticket) {
            return response()->json(['found' => false, 'message' => 'Tiket tidak ditemukan atau belum valid.']);
        }

        $wristband = Wristband::where('ticket_id', $ticket->id)->first();

        return response()->json([
            'found'     => true,
            'name'      => $ticket->user?->name,
            'email'     => $ticket->user?->email,
            'category'  => $ticket->category?->full_label,
            'status'    => $ticket->status,
            'wristband' => $wristband ? $wristband->qr_code : null,
        ]);
    }

    public function unlinkFromTicket(Ticket $ticket)
    {
        $wristband = Wristband::where('ticket_id', $ticket->id)->first();

        if (!$wristband) {
            return back()->with('error', 'Wristband tidak ditemukan untuk tiket ini.');
        }

        $qr = $wristband->qr_code;
        $wristband->update(['ticket_id' => null, 'user_id' => null, 'linked_at' => null]);

        ActivityLogger::log('wristband_unlinked', "Wristband {$qr} unlinked from ticket {$ticket->public_code} ({$ticket->user?->name})", $ticket, ['wristband_qr' => $qr]);

        return back()->with('success', "Wristband {$qr} berhasil di-unlink dari tiket {$ticket->public_code}.");
    }

    public function link(Request $request)
    {
        $request->validate([
            'ticket_code'   => ['required', 'string'],
            'wristband_qr'  => ['required', 'string', 'max:128'],
        ]);

        // Accept raw UUID, full ticket URL (/my-tickets/123 or /my-tickets/{uuid}), or bare ID
        $raw = trim($request->ticket_code);
        $path = parse_url($raw, PHP_URL_PATH);
        $identifier = $path ? basename(rtrim($path, '/')) : $raw;

        $ticket = Ticket::with('user')
            ->when(ctype_digit($identifier),
                fn ($q) => $q->whereKey((int) $identifier),
                fn ($q) => $q->where('public_code', $identifier)
            )
            ->whereIn('status', ['issued', 'checked_in'])
            ->first();

        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Tiket tidak ditemukan atau belum valid.'], 404);
        }

        // Check if ticket already has a wristband
        $existing = Wristband::where('ticket_id', $ticket->id)->first();
        if ($existing) {
            return response()->json(['success' => false, 'message' => "Tiket ini sudah terhubung ke wristband {$existing->qr_code}."], 422);
        }

        // Check if wristband QR is already used
        $wristbandTaken = Wristband::where('qr_code', $request->wristband_qr)->whereNotNull('ticket_id')->first();
        if ($wristbandTaken) {
            return response()->json(['success' => false, 'message' => 'Wristband QR ini sudah digunakan.'], 422);
        }

        $wristband = Wristband::updateOrCreate(
            ['qr_code' => $request->wristband_qr],
            ['ticket_id' => $ticket->id, 'user_id' => $ticket->user_id, 'linked_at' => now()]
        );

        ActivityLogger::log('wristband_linked', "Wristband linked to ticket {$ticket->public_code} for {$ticket->user?->name}", $ticket, ['wristband_qr' => $request->wristband_qr]);

        return response()->json([
            'success'  => true,
            'message'  => "Wristband berhasil dihubungkan ke {$ticket->user?->name}.",
            'ticket'   => ['code' => $ticket->public_code, 'user' => $ticket->user?->name, 'email' => $ticket->user?->email],
            'wristband_qr' => $wristband->qr_code,
        ]);
    }
}
