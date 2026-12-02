<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\BazaarCode;
use App\Models\Event;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BazaarCodeController extends Controller
{
    public function index(Request $request)
    {
        $event = Event::where('is_active', true)->first();
        $codes = BazaarCode::with(['ticket.user', 'user'])
            ->when($event, fn($q) => $q->where('event_id', $event->id))
            ->when($request->filled('q'), function($q) use ($request) {
                $term = $request->string('q')->toString();
                $q->where(fn($q2) => $q2->where('code','like',"%{$term}%")
                    ->orWhere('assigned_name','like',"%{$term}%")
                    ->orWhere('assigned_email','like',"%{$term}%"));
            })
            ->when($request->filled('status'), function($q) use ($request) {
                if ($request->input('status') === 'used') $q->whereNotNull('ticket_id');
                elseif ($request->input('status') === 'linked') $q->whereNotNull('user_id');
                elseif ($request->input('status') === 'unlinked') $q->whereNull('user_id')->whereNull('ticket_id');
                else $q->whereNull('ticket_id');
            })
            ->latest()->paginate(50)->withQueryString();

        return view('admin.bazaar-codes.index', compact('event', 'codes'));
    }

    public function store(Request $request)
    {
        $event = Event::where('is_active', true)->firstOrFail();
        $data = $request->validate([
            'assigned_name'  => ['required','string','max:255'],
            'assigned_email' => ['nullable','email','max:255'],
            'quantity'       => ['required','integer','min:1','max:100'],
        ]);

        $generated = [];
        $attempts = 0;
        while (count($generated) < $data['quantity'] && $attempts < 500) {
            $code = strtoupper(Str::random(6));
            if (!BazaarCode::where('event_id', $event->id)->where('code', $code)->exists()) {
                $generated[] = [
                    'event_id'       => $event->id,
                    'code'           => $code,
                    'assigned_name'  => $data['assigned_name'],
                    'assigned_email' => $data['assigned_email'] ?? null,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];
            }
            $attempts++;
        }

        BazaarCode::insert($generated);
        ActivityLogger::log('bazaar_codes_generated', "Generated ".count($generated)." bazaar code(s) for \"{$data['assigned_name']}\"", null, [
            'quantity'       => count($generated),
            'assigned_name'  => $data['assigned_name'],
            'assigned_email' => $data['assigned_email'] ?? null,
            'event_id'       => $event->id,
        ]);
        return back()->with('success', count($generated).' code(s) generated for '.$data['assigned_name'].'.');
    }

    public function linkUser(Request $request, BazaarCode $bazaarCode)
    {
        if ($bazaarCode->ticket_id) {
            return back()->withErrors(['link_'.$bazaarCode->id => 'This code has already been used.']);
        }

        $data = $request->validate([
            'email_'.$bazaarCode->id => ['required','email'],
        ], [], ['email_'.$bazaarCode->id => 'email']);

        $email = $data['email_'.$bazaarCode->id];
        $user  = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['link_'.$bazaarCode->id => "No registered user found with email \"{$email}\". They need to register first."]);
        }

        // Block if this user already has a code linked for this event
        $existing = BazaarCode::where('event_id', $bazaarCode->event_id)
            ->where('user_id', $user->id)
            ->where('id', '!=', $bazaarCode->id)
            ->whereNull('ticket_id')
            ->first();

        if ($existing) {
            return back()->withErrors(['link_'.$bazaarCode->id => "This user already has an active code ({$existing->code}) for this event."]);
        }

        $bazaarCode->update(['user_id' => $user->id]);
        ActivityLogger::log('bazaar_code_linked', "Linked code {$bazaarCode->code} to {$user->name} ({$user->email})", $bazaarCode, [
            'code'       => $bazaarCode->code,
            'user_email' => $user->email,
        ]);
        return back()->with('success', "Code {$bazaarCode->code} linked to {$user->name}.");
    }

    public function unlinkUser(BazaarCode $bazaarCode)
    {
        if ($bazaarCode->ticket_id) {
            return back()->withErrors(['link_'.$bazaarCode->id => 'This code has already been used and cannot be unlinked.']);
        }

        $bazaarCode->update(['user_id' => null]);
        ActivityLogger::log('bazaar_code_unlinked', "Unlinked code {$bazaarCode->code}", $bazaarCode, ['code' => $bazaarCode->code]);
        return back()->with('success', "Code {$bazaarCode->code} unlinked.");
    }

    public function destroy(BazaarCode $bazaarCode)
    {
        if ($bazaarCode->ticket_id) {
            return back()->withErrors(['code' => 'This code has already been used and cannot be deleted.']);
        }
        ActivityLogger::log('bazaar_code_deleted', "Deleted bazaar code {$bazaarCode->code}", null, ['code' => $bazaarCode->code, 'assigned_name' => $bazaarCode->assigned_name]);
        $bazaarCode->delete();
        return back()->with('success', 'Code deleted.');
    }
}
