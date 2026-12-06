<?php
namespace App\Http\Controllers;

use App\Jobs\GenerateTicketQr;
use App\Services\ActivityLogger;
use App\Models\BazaarPendingSignup;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class BazaarSignupController extends Controller
{
    public function show(string $code)
    {
        $signup = BazaarPendingSignup::where('code', $code)->whereNull('used_at')->firstOrFail();
        return view('bazaar-signup.show', compact('signup', 'code'));
    }

    public function register(Request $request, string $code)
    {
        $signup = BazaarPendingSignup::where('code', $code)->whereNull('used_at')->firstOrFail();

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'nik'      => ['required', 'digits:16', 'unique:users,nik'],
        ]);

        $category = $signup->category;

        $user = DB::transaction(function () use ($data, $signup, $category) {
            // Final slot check inside transaction with lock
            $available = DB::table('ticket_categories')
                ->where('id', $category->id)
                ->where('is_active', true)
                ->whereColumn('sold', '<', 'quota')
                ->where(fn($q) => $q->whereNull('issued_limit')->orWhereColumn('sold', '<', 'issued_limit'))
                ->lockForUpdate()
                ->exists();

            if (!$available) {
                return ['error' => 'slot_full'];
            }
            $user = User::create([
                'name'          => $data['name'],
                'email'         => $data['email'],
                'phone'         => $data['phone'] ?? null,
                'password'      => Hash::make($data['password']),
                'nik'           => $data['nik'],
                'id_proof_path' => $signup->ktp_path,
                'ktp_status'    => 'verified',
            ]);

            DB::table('ticket_categories')->where('id', $category->id)->increment('sold');

            $ticket = Ticket::create([
                'event_id'           => $category->event_id,
                'ticket_category_id' => $category->id,
                'user_id'            => $user->id,
                'public_code'        => (string) Str::uuid(),
                'proof_path'         => $signup->resi_path,
                'status'             => 'issued',
                'registration_type'  => 'bazaar',
            ]);

            $signup->update(['used_at' => now(), 'ticket_id' => $ticket->id]);

            return $user;
        });

        if (is_array($user) && isset($user['error'])) {
            return back()->withErrors(['email' => 'Maaf, slot sudah penuh. Hubungi panitia.']);
        }

        $ticket = Ticket::where('user_id', $user->id)->latest()->first();
        GenerateTicketQr::dispatch($ticket);

        ActivityLogger::log('bazaar_signup_completed', "Bazaar signup completed: {$user->name} ({$user->email})", $user, ['nik' => $user->nik]);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('tickets.show', $ticket)->with('just_checked_out', true);
    }
}
