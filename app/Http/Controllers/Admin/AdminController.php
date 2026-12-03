<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateTicketQr;
use App\Mail\TicketRejected;
use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\Setting;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'users' => User::count(),
            'tickets' => Ticket::count(),
            'pending_validation' => Ticket::where('status', 'pending_validation')->count(),
            'issued' => Ticket::where('status', 'issued')->count(),
            'checked_in' => Ticket::where('status', 'checked_in')->count(),
        ];

        $recentTickets = Ticket::with(['user', 'category', 'event'])->latest()->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'recentTickets'));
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
        abort_unless(auth()->user()->email === 'admin@admin.com', 403);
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

        return redirect()->route('admin.users')->with('success', 'Akun ' . $user->name . ' berhasil diperbarui.');
    }

    public function tickets(Request $request)
    {
        $tickets = Ticket::with(['user', 'event', 'category'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q')->toString();
                $query->where(fn ($q) => $q->where('public_code', 'like', "%{$term}%")
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.tickets', compact('tickets'));
    }

    public function validateTicket(Ticket $ticket)
    {
        abort_unless($ticket->status === 'pending_validation', 422);

        $ticket->load(['user', 'category']);
        $ticket->update(['status' => 'issued']);
        GenerateTicketQr::dispatch($ticket);

        ActivityLogger::log('ticket_validated', "Validated ticket for {$ticket->user?->name} ({$ticket->user?->email}) — {$ticket->category?->name}", $ticket, [
            'ticket_code' => $ticket->public_code,
            'user_email'  => $ticket->user?->email,
            'category'    => $ticket->category?->name,
        ]);

        return back()->with('success', "Ticket {$ticket->public_code} validated. QR code and confirmation email will be sent shortly.");
    }

    public function rejectTicket(Ticket $ticket)
    {
        abort_unless($ticket->status === 'pending_validation', 422);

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
            ? $event->categories()->where('is_active', true)->whereColumn('sold', '<', 'quota')->exists()
            : false;

        if ($stillAvailable) {
            Mail::to($ticket->user->email)->queue(new TicketRejected($ticket));
        }

        return back()->with('success', "Ticket {$ticket->public_code} rejected." . ($stillAvailable ? ' Rejection email sent.' : ' No email sent (sold out).'));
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
        return view('admin.events.form', ['event' => $event, 'categories' => $event->categories()->orderBy('id')->get()]);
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
            'name' => ['required', 'string', 'max:100', Rule::unique('ticket_categories')->where('event_id', $event->id)->ignore($category?->id)],
            'quota' => ['required', 'integer', 'min:1', 'max:1000000'],
            'max_per_order' => ['required', 'integer', 'in:1'],
            'display_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'batch_type' => ['required', 'string', 'in:normal,bazaar'],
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
            'admin_wa_number' => Setting::get('admin_wa_number', ''),
        ];
        return view('admin.settings', compact('settings'));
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
}
