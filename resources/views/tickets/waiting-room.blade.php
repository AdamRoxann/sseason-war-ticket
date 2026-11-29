@extends('layouts.app')
@section('content')<div class="mx-auto max-w-2xl py-16 text-center"><p class="text-xs uppercase tracking-[.3em] text-gold">Virtual Waiting Room</p><h1 class="mt-4 font-display text-5xl">Please stay in line</h1><p class="mt-5 text-cream/70">Please keep this page open. Your turn will be assigned automatically.</p><div class="my-10 rounded-3xl border border-gold/30 bg-black/20 p-10"><p class="text-xs uppercase tracking-widest text-cream/50">Your queue position</p><p id="queue-position" class="mt-3 font-display text-7xl text-gold">{{ $status['position'] ?? '—' }}</p><p id="queue-status" class="mt-4 text-lg">{{ $status['status']==='admitted'?'Your turn is here!':'Waiting for your turn…' }}</p></div><a id="continue-link" href="{{ route('waiting-room.checkout-form',$entry) }}" class="{{ $entry->status==='admitted'?'':'hidden' }} rounded-full bg-gold px-8 py-3 font-semibold text-olive">Continue to ticket selection</a><p class="mt-6 text-xs text-cream/40">Queue ID: {{ $entry->queue_token }}</p></div>
<script>
@if(auth()->check())
window.Echo?.private('users.{{ auth()->id() }}').listen('.queue.status.updated', (d) => { const p=document.getElementById('queue-position'), s=document.getElementById('queue-status'), l=document.getElementById('continue-link'); if(d.status==='admitted'){p.textContent='—';s.textContent=d.message??'Your turn is here!';l.classList.remove('hidden');} });
@endif
(function () {
    const pos = document.getElementById('queue-position');
    const status = document.getElementById('queue-status');
    const link = document.getElementById('continue-link');
    const endpoint = @json(route('waiting-room.show', $entry));

    let delay = 5000;
    let timer = null;
    let stopped = false;
    let inFlight = false;

    function stopPolling() {
        stopped = true;
        if (timer !== null) clearTimeout(timer);
    }

    function scheduleNext() {
        if (stopped) return;

        // Add jitter so visitors do not all poll at the same moment.
        const jitter = Math.floor(Math.random() * 2000);
        timer = setTimeout(refresh, delay + jitter);
    }

    async function refresh() {
        if (stopped || inFlight) return;
        inFlight = true;

        try {
            const response = await fetch(endpoint, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                cache: 'no-store'
            });

            if (!response.ok) {
                if (response.status === 401 || response.status === 403 || response.status === 404) {
                    stopPolling();
                    return;
                }
                delay = Math.min(delay * 1.5, 15000);
                return;
            }

            const data = await response.json();

            pos.textContent = data.position ?? '—';

            status.textContent =
                data.status === 'admitted' ? 'Your turn is here!' :
                data.status === 'completed' ? 'Ticket confirmed' :
                data.status === 'expired' ? 'Your access expired' :
                'Waiting for your turn…';

            if (data.status === 'admitted') {
                link.classList.remove('hidden');
                stopPolling();
                return;
            }

            if (data.status === 'expired' || data.status === 'completed') {
                stopPolling();
                return;
            }

            // Gradually reduce polling frequency while still waiting.
            delay = Math.min(delay + 2000, 15000);

        } catch (error) {
            // Back off on network errors instead of repeatedly retrying.
            delay = Math.min(delay * 1.5, 15000);
        } finally {
            inFlight = false;
            scheduleNext();
        }
    }

    // The initial HTML already contains the initial queue status.
    scheduleNext();
})();
</script>@endsection
