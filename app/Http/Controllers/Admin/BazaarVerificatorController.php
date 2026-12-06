<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateTicketQr;
use App\Services\ActivityLogger;
use App\Models\BazaarPendingSignup;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BazaarVerificatorController extends Controller
{
    public function index()
    {
        $categories = TicketCategory::whereHas('event', fn($q) => $q->where('is_active', true))
            ->where('is_active', true)
            ->where('batch_type', 'bazaar')
            ->get();
        return view('admin.bazaar.verificator', compact('categories'));
    }

    public function checkNik(Request $request)
    {
        $request->validate([
            'nik'   => ['nullable', 'digits:16'],
            'email' => ['nullable', 'email'],
        ]);

        if (empty($request->nik) && empty($request->email)) {
            return response()->json(['error' => 'Isi NIK atau email untuk pencarian.'], 422);
        }

        $user = null;
        if (!empty($request->nik)) {
            $user = User::where('nik', $request->nik)->first();
        }
        if (!$user && !empty($request->email)) {
            $user = User::where('email', $request->email)->first();
        }

        if ($user) {
            return response()->json([
                'found' => true,
                'user' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'nik' => $user->nik],
            ]);
        }
        return response()->json(['found' => false]);
    }

    public function issueToExisting(Request $request)
    {
        $request->validate([
            'user_id'            => ['required', 'exists:users,id'],
            'ticket_category_id' => ['required', 'exists:ticket_categories,id'],
            'resi'               => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:25600'],
        ]);

        $user     = User::findOrFail($request->user_id);
        $category = TicketCategory::findOrFail($request->ticket_category_id);

        $resiPath = $request->file('resi')->store('bazaar-resi', 'public');

        $result = DB::transaction(function () use ($user, $category, $resiPath) {
            $available = DB::table('ticket_categories')
                ->where('id', $category->id)
                ->where('is_active', true)
                ->whereColumn('sold', '<', 'quota')
                ->where(fn($q) => $q->whereNull('issued_limit')->orWhereColumn('sold', '<', 'issued_limit'))
                ->lockForUpdate()
                ->exists();

            if (!$available) {
                return ['error' => 'Slot penuh untuk kategori ini.'];
            }

            $existing = Ticket::where('user_id', $user->id)
                ->where('event_id', $category->event_id)
                ->whereIn('status', ['pending_validation', 'issued', 'checked_in', 'hold'])
                ->first();
            if ($existing) {
                return ['error' => 'User sudah memiliki tiket aktif.'];
            }

            DB::table('ticket_categories')->where('id', $category->id)->increment('sold');
            return Ticket::create([
                'event_id'           => $category->event_id,
                'ticket_category_id' => $category->id,
                'user_id'            => $user->id,
                'public_code'        => (string) Str::uuid(),
                'proof_path'         => $resiPath,
                'status'             => 'issued',
                'registration_type'  => 'bazaar',
            ]);
        });

        if (is_array($result) && isset($result['error'])) {
            return response()->json(['success' => false, 'message' => $result['error']], 422);
        }

        $ticket = $result;
        GenerateTicketQr::dispatch($ticket);
        ActivityLogger::log('bazaar_ticket_issued', "Bazaar ticket issued to {$user->name} ({$user->email}) — {$category->name}", $ticket, ['user_email' => $user->email, 'category' => $category->name]);

        return response()->json(['success' => true, 'ticket_code' => $ticket->public_code, 'ticket_id' => $ticket->id, 'message' => "Tiket berhasil diterbitkan untuk {$user->name}."]);
    }

    public function generateSignup(Request $request)
    {
        $request->validate([
            'name'               => ['required', 'string', 'max:255'],
            'nik'                => ['nullable', 'digits:16'],
            'email'              => ['nullable', 'email', 'max:255'],
            'ticket_category_id' => ['required', 'exists:ticket_categories,id'],
            'resi'               => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:25600'],
            'ktp'                => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:25600'],
        ]);

        $category = TicketCategory::findOrFail($request->ticket_category_id);

        $available = DB::table('ticket_categories')
            ->where('id', $category->id)
            ->where('is_active', true)
            ->whereColumn('sold', '<', 'quota')
            ->where(fn($q) => $q->whereNull('issued_limit')->orWhereColumn('sold', '<', 'issued_limit'))
            ->exists();

        if (!$available) {
            return response()->json(['success' => false, 'message' => 'Slot penuh untuk kategori ini.'], 422);
        }

        $resiPath = $request->file('resi')->store('bazaar-resi', 'public');
        $ktpPath  = $request->hasFile('ktp') ? $request->file('ktp')->store('bazaar-ktp', 'public') : null;

        $signup = BazaarPendingSignup::create([
            'code'               => Str::random(32),
            'name'               => $request->name,
            'nik'                => $request->nik,
            'email'              => $request->email ?: null,
            'resi_path'          => $resiPath,
            'ktp_path'           => $ktpPath,
            'ticket_category_id' => $category->id,
        ]);

        ActivityLogger::log('bazaar_signup_generated', "Bazaar signup QR generated for {$signup->name} (NIK: {$signup->nik}) — {$category->name}", null, ['name' => $signup->name, 'nik' => $signup->nik]);

        return response()->json([
            'success'    => true,
            'signup_url' => url('/bazaar-signup/' . $signup->code),
            'code'       => $signup->code,
        ]);
    }
}
