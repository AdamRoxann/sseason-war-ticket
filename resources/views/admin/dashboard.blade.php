@extends('layouts.app')
@section('content')
<div class="py-10">
    <p class="text-xs uppercase tracking-[.3em] text-gold">Event operations</p>
    <h1 class="mt-3 font-display text-5xl">Admin dashboard</h1>
    {{-- Live waiting room counter --}}
    <div class="mt-6 rounded-2xl border border-gold/30 p-5" style="background:rgba(0,0,0,0.55)">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div>
                <p class="text-xs uppercase tracking-widest text-gold mb-1">Live — Waiting Room</p>
                <div class="flex items-stretch mt-2">
                    <div style="padding-right:2.5rem">
                        <p class="text-xs text-cream/50 mb-2">Dalam Antrian</p>
                        <p id="wr-waiting" class="font-display text-4xl text-cream">—</p>
                    </div>
                    <div style="border-left:1px solid rgba(244,236,215,0.1);padding-left:2.5rem;padding-right:2.5rem">
                        <p class="text-xs text-cream/50 mb-2">Sedang Checkout</p>
                        <p id="wr-admitted" class="font-display text-4xl text-gold">—</p>
                    </div>
                    <div style="border-left:1px solid rgba(244,236,215,0.1);padding-left:2.5rem">
                        <p class="text-xs text-cream/50 mb-2">Total Aktif</p>
                        <p id="wr-total" class="font-display text-4xl text-cream">—</p>
                    </div>
                </div>
            </div>
            <div class="text-right">
                <span id="wr-status" class="text-xs text-cream/30">Memuat…</span>
            </div>
        </div>
    </div>

    {{-- Summary row --}}
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="rounded-2xl border border-gold/20 p-6" style="background:rgba(0,0,0,0.55)">
            <p class="text-sm text-cream/55">Registered Users</p>
            <p class="mt-2 font-display text-4xl text-gold">{{ number_format($stats['users']) }}</p>
        </div>
        <div class="rounded-2xl border border-gold/20 p-6" style="background:rgba(0,0,0,0.55)">
            <p class="text-sm text-cream/55">Total Resi Diterima</p>
            <p class="mt-2 font-display text-4xl text-gold">{{ number_format($stats['resi_diterima']) }}</p>
        </div>
        <div class="rounded-2xl border border-gold/20 p-6" style="background:rgba(0,0,0,0.55)">
            <p class="text-sm text-cream/55">Checked In</p>
            <p class="mt-2 font-display text-4xl text-gold">{{ number_format($stats['checked_in']) }}</p>
        </div>
    </div>

    {{-- Ticket breakdown --}}
    <div class="mt-4 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-amber-500/25 p-6" style="background:rgba(0,0,0,0.55)">
            <p class="text-sm text-amber-400/70">Resi Under Review</p>
            <p class="mt-2 font-display text-4xl text-amber-400">{{ number_format($stats['pending_validation']) }}</p>
        </div>
        <div class="rounded-2xl border border-green-500/25 p-6" style="background:rgba(0,0,0,0.55)">
            <p class="text-sm text-green-400/70">Total Resi Approve</p>
            <p class="mt-2 font-display text-4xl text-green-400">{{ number_format($stats['issued']) }}</p>
        </div>
        <div class="rounded-2xl border border-red-500/20 p-6" style="background:rgba(0,0,0,0.55)">
            <p class="text-sm text-red-400/70">Resi Ditolak/Reupload</p>
            <p class="mt-2 font-display text-4xl text-red-400">{{ number_format($stats['rejected']) }}</p>
        </div>
    </div>
    <div class="mt-4 grid gap-4 sm:grid-cols-1 max-w-xs">
        <div class="rounded-2xl border border-purple-500/25 p-6" style="background:rgba(0,0,0,0.55)">
            <p class="text-sm text-purple-400/70">Hold</p>
            <p class="mt-2 font-display text-4xl text-purple-400">{{ number_format($stats['hold']) }}</p>
        </div>
    </div>
    {{-- Wristband linked by tier --}}
    <div class="mt-8 rounded-2xl border border-gold/20 p-6" style="background:rgba(0,0,0,0.55)">
        <p class="text-xs uppercase tracking-widest text-gold mb-4">Wristband Linked by Tier</p>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs text-cream/50 border-b border-cream/10">
                        <th class="pb-2 font-normal">Category</th>
                        <th class="pb-2 font-normal text-right">Tickets</th>
                        <th class="pb-2 font-normal text-right">Linked</th>
                        <th class="pb-2 font-normal text-right">Not linked</th>
                        <th class="pb-2 pl-4 font-normal">Progress</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($wristbandStats as $row)
                    @php
                        $pct      = $row->ticket_count > 0 ? round($row->linked_count / $row->ticket_count * 100) : 0;
                        $unlinked = $row->ticket_count - $row->linked_count;
                        $label    = $row->calling ? $row->calling . ' — ' . $row->name : $row->name;
                    @endphp
                    <tr class="border-b border-cream/5 last:border-0">
                        <td class="py-3 pr-4 font-medium text-cream/90">{{ $label }}</td>
                        <td class="py-3 text-right text-cream/60">{{ number_format($row->ticket_count) }}</td>
                        <td class="py-3 text-right font-semibold text-gold">{{ number_format($row->linked_count) }}</td>
                        <td class="py-3 text-right {{ $unlinked > 0 ? 'text-amber-400/70' : 'text-cream/30' }}">{{ number_format($unlinked) }}</td>
                        <td class="py-3 pl-4 w-36">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 rounded-full bg-cream/10 h-1.5 overflow-hidden">
                                    <div class="h-full rounded-full bg-gold" style="width:{{ $pct }}%"></div>
                                </div>
                                <span class="text-xs text-cream/40 w-8 text-right">{{ $pct }}%</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t border-cream/15">
                        <td class="pt-3 text-xs text-cream/40">Total</td>
                        <td class="pt-3 text-right text-xs text-cream/40">{{ number_format($wristbandStats->sum('ticket_count')) }}</td>
                        <td class="pt-3 text-right text-xs font-semibold text-gold">{{ number_format($wristbandStats->sum('linked_count')) }}</td>
                        <td class="pt-3 text-right text-xs text-amber-400/70">{{ number_format($wristbandStats->sum('ticket_count') - $wristbandStats->sum('linked_count')) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <a class="rounded-full bg-gold px-5 py-3 font-semibold text-olive" href="{{ route('admin.users') }}">View all users</a>
        <a class="rounded-full border border-gold/50 px-5 py-3 font-semibold text-gold" href="{{ route('admin.tickets') }}">View all tickets / QR codes</a>
        <a class="rounded-full border border-gold/50 px-5 py-3 font-semibold text-gold" href="{{ route('admin.scan') }}">Helpdesk & Regist</a>
        @if(auth()->user()->email === 'admin@admin.com')
        <a class="rounded-full border border-gold/50 px-5 py-3 font-semibold text-gold" href="{{ route('admin.events') }}">Manage events & ticket tiers</a>
        @endif
        <a class="rounded-full border border-gold/50 px-5 py-3 font-semibold text-gold" href="{{ route('admin.bazaar.verificator') }}">Bazaar verificator</a>
<a class="rounded-full border border-gold/50 px-5 py-3 font-semibold text-gold" href="{{ route('admin.gate') }}">Gate scanner</a>
    </div>
    <h2 class="mt-10 text-xl font-semibold">Recent tickets</h2>
    <div class="mt-4 overflow-x-auto rounded-2xl border border-cream/10">
        <table class="w-full text-left text-sm"><thead class="text-cream/60" style="background:rgba(0,0,0,0.65)"><tr><th class="p-4">Attendee</th><th class="p-4">Tier</th><th class="p-4">Ticket code</th><th class="p-4">Status</th></tr></thead>
        <tbody>@forelse($recentTickets as $ticket)<tr class="border-t border-cream/10"><td class="p-4">{{ $ticket->user?->name }}</td><td class="p-4">{{ $ticket->category?->name }}</td><td class="p-4 font-mono text-xs">{{ $ticket->public_code }}</td><td class="p-4">{{ str_replace('_',' ',$ticket->status) }}</td></tr>@empty<tr><td colspan="4" class="p-4 text-cream/50">No tickets issued yet.</td></tr>@endforelse</tbody></table>
    </div>
</div>

<script>
(function () {
    const url = '{{ route('admin.queue-stats') }}';
    function fmt(n) { return n.toLocaleString('id-ID'); }
    function update() {
        fetch(url)
            .then(r => r.json())
            .then(data => {
                document.getElementById('wr-waiting').textContent  = fmt(data.waiting);
                document.getElementById('wr-admitted').textContent = fmt(data.admitted);
                document.getElementById('wr-total').textContent    = fmt(data.total);
                document.getElementById('wr-status').textContent   = 'Diperbarui ' + new Date().toLocaleTimeString('id-ID');
            })
            .catch(() => {
                document.getElementById('wr-status').textContent = 'Gagal memuat';
            });
    }
    update();
    setInterval(update, 15000);
})();
</script>
@endsection
