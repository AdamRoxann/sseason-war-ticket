@extends('layouts.app')
@section('content')
<div class="py-10 max-w-7xl">
    <p class="text-xs uppercase tracking-[.3em] text-gold">Admin</p>
    <h1 class="mt-3 font-display text-5xl">Activity Logs</h1>
    <p class="mt-2 text-sm text-cream/50">Every admin action — who did what and when.</p>

    {{-- Filters --}}
    <form method="GET" class="mt-6 flex flex-wrap gap-3 items-end">
        <div class="flex-1" style="min-width:220px">
            <label class="block text-xs text-cream/50 mb-1">Search description</label>
            <input name="q" value="{{ request('q') }}" placeholder="e.g. email, ticket code, name…" class="form-input w-full text-sm py-2">
        </div>
        <div>
            <label class="block text-xs text-cream/50 mb-1">Action</label>
            <select name="action" class="form-input text-sm py-2" style="min-width:200px">
                <option value="">All actions</option>
                @foreach($actions as $act)
                    <option value="{{ $act }}" @selected(request('action') === $act)>{{ str_replace('_', ' ', $act) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-cream/50 mb-1">Admin</label>
            <select name="admin" class="form-input text-sm py-2" style="min-width:160px">
                <option value="">All admins</option>
                @foreach($admins as $admin)
                    <option value="{{ $admin->id }}" @selected(request('admin') == $admin->id)>{{ $admin->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="rounded-full bg-gold px-5 py-2 text-sm font-semibold text-olive">Filter</button>
        @if(request('action') || request('admin') || request('q'))
            <a href="{{ route('admin.activity-logs') }}" class="rounded-full border border-cream/20 px-5 py-2 text-sm text-cream/60 hover:text-cream">Clear</a>
        @endif
    </form>

    {{-- Table --}}
    <div class="mt-6 rounded-2xl border border-cream/10 overflow-hidden" style="background:rgba(0,0,0,0.35)">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-cream/10 text-xs uppercase tracking-wider text-cream/40">
                    <th class="px-5 py-3 text-left">Time</th>
                    <th class="px-5 py-3 text-left">Admin</th>
                    <th class="px-5 py-3 text-left">Action</th>
                    <th class="px-5 py-3 text-left">Description</th>
                    <th class="px-5 py-3 text-left">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream/5">
                @forelse($logs as $log)
                <tr class="hover:bg-white/[0.02] transition-colors">
                    <td class="px-5 py-3 text-xs text-cream/40 whitespace-nowrap">
                        {{ $log->created_at->timezone('Asia/Jakarta')->format('d M Y') }}<br>
                        <span class="text-cream/25">{{ $log->created_at->timezone('Asia/Jakarta')->format('H:i:s') }} WIB</span>
                    </td>
                    <td class="px-5 py-3 whitespace-nowrap">
                        @if($log->user)
                            <span class="text-cream/80 font-medium">{{ $log->user->name }}</span><br>
                            <span class="text-xs text-cream/35">{{ $log->user->email }}</span>
                        @else
                            <span class="text-cream/30 italic">System</span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        @php
                            $badgeColor = match(true) {
                                str_starts_with($log->action, 'ticket_validate') => 'bg-green-500/15 text-green-300 border-green-500/30',
                                str_starts_with($log->action, 'ticket_reject')   => 'bg-red-500/15 text-red-300 border-red-500/30',
                                str_starts_with($log->action, 'ticket_check')    => 'bg-blue-500/15 text-blue-300 border-blue-500/30',
                                str_starts_with($log->action, 'event_')          => 'bg-purple-500/15 text-purple-300 border-purple-500/30',
                                str_starts_with($log->action, 'category_')       => 'bg-indigo-500/15 text-indigo-300 border-indigo-500/30',
                                str_starts_with($log->action, 'bazaar_')         => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
                                str_starts_with($log->action, 'settings_')       => 'bg-cream/10 text-cream/50 border-cream/20',
                                default                                           => 'bg-cream/5 text-cream/40 border-cream/15',
                            };
                        @endphp
                        <span class="inline-block rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $badgeColor }}">
                            {{ str_replace('_', ' ', $log->action) }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-cream/70">
                        {{ $log->description }}
                        @if($log->properties)
                            <button
                                type="button"
                                onclick="this.nextElementSibling.classList.toggle('hidden')"
                                class="ml-2 text-xs text-gold/60 hover:text-gold"
                            >details</button>
                            <pre class="hidden mt-2 rounded-lg bg-black/40 p-3 text-xs text-cream/50 overflow-x-auto">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-xs text-cream/30 whitespace-nowrap font-mono">{{ $log->ip_address ?? '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-12 text-center text-cream/30">No activity logs yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($logs->hasPages())
    <div class="mt-6">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
