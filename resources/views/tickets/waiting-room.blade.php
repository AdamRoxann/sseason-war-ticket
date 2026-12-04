@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-2xl py-16 text-center">
    <p class="text-xs uppercase tracking-[.3em] text-gold">Ruang Tunggu Pendaftaran SS Fashion</p>
    <h1 id="waiting-heading" class="mt-4 font-display text-5xl">{{ $entry->status === 'admitted' ? 'Giliranmu Telah Tiba!' : 'Mohon tunggu sebentar' }}</h1>
    <p id="waiting-sub" class="mt-5 text-cream/70">{{ $entry->status === 'admitted' ? 'Silakan klik tombol di bawah ini sekarang juga untuk memilih dan memesan tiket Anda.' : 'Tetap di halaman ini. Jika halaman ditutup atau di-refresh, posisi antrian Anda akan terulang dari paling belakang.' }}</p>

    {{-- Countdown timer — only visible when admitted --}}
    <div id="admit-timer" style="{{ $entry->status === 'admitted' ? '' : 'display:none' }};margin-top:1.75rem">
        <p style="font-size:0.8rem;color:rgba(244,236,215,0.5);margin-bottom:0.75rem">Segera klik dalam</p>
        <div id="timer-bar" style="display:inline-flex;align-items:center;gap:0.75rem;border:1px solid rgba(215,189,114,0.3);border-radius:9999px;padding:0.5rem 1.25rem;margin-bottom:0.75rem;background:rgba(0,0,0,0.2)">
            <svg width="36" height="36" viewBox="0 0 36 36" style="transform:rotate(-90deg)">
                <circle cx="18" cy="18" r="15" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="3"/>
                <circle id="timer-ring" cx="18" cy="18" r="15" fill="none" stroke="#D7BD72" stroke-width="3"
                    stroke-dasharray="{{ 2 * M_PI * 15 }}"
                    stroke-dashoffset="0"
                    stroke-linecap="round"/>
            </svg>
            <div style="text-align:left">
                <span id="timer-display" style="font-size:1.1rem;font-weight:700;font-variant-numeric:tabular-nums">5:00</span>
                <span id="timer-label" style="display:block;font-size:0.7rem;text-transform:uppercase;letter-spacing:0.1em;color:rgba(244,236,215,0.5)">waktu tersisa</span>
            </div>
        </div>
        <p id="timer-warning" style="font-size:0.8rem;color:rgba(244,236,215,0.5);margin-bottom:2rem">sebelum giliran Anda hangus dan dialihkan ke antrian berikutnya.</p>
    </div>

    <a id="continue-link" href="{{ route('waiting-room.checkout-form',$entry) }}" class="{{ $entry->status==='admitted'?'':'hidden' }} rounded-full bg-gold px-8 py-3 font-semibold text-olive">Lanjut pilih tiket</a>

    <div class="my-10 rounded-3xl border border-gold/30 bg-black/20 p-10">
        <p class="text-xs uppercase tracking-widest text-cream/50">Posisi antrianmu</p>
        <p id="queue-position" class="mt-3 font-display text-7xl text-gold">{{ $status['position'] ?? '—' }}</p>
        <p id="queue-status" class="mt-4 text-lg">{{ $status['status']==='admitted'?'Giliranmu telah tiba!':'Sedang menunggu giliran…' }}</p>
    </div>
    <p class="mt-6 text-xs text-cream/40">ID Antrian: {{ $entry->queue_token }}</p>
</div>
<script>
(function () {
    const pos           = document.getElementById('queue-position');
    const statusEl      = document.getElementById('queue-status');
    const link          = document.getElementById('continue-link');
    const heading       = document.getElementById('waiting-heading');
    const sub           = document.getElementById('waiting-sub');
    const admitTimer    = document.getElementById('admit-timer');
    const ring          = document.getElementById('timer-ring');
    const display       = document.getElementById('timer-display');
    const timerLabel    = document.getElementById('timer-label');
    const timerBar      = document.getElementById('timer-bar');
    const endpoint      = @json(route('waiting-room.show', $entry));
    const homeUrl       = @json(route('home'));
    const ticketWarUrl  = @json(route('ticket-war'));
    const availabilityUrl = @json(route('ticket-war.availability'));
    const circumference = 2 * Math.PI * 15;

    let pollDelay   = 5000;
    let pollTimer   = null;
    let pollStopped = false;
    let inFlight    = false;
    let countdownTimer = null;
    let expiresAt   = null;
    let totalMs     = null;

    @if($entry->status === 'admitted' && $entry->expires_at)
    expiresAt = new Date(@json($entry->expires_at->toIso8601String())).getTime();
    totalMs   = {{ config('ticketwar.access_minutes') * 60 * 1000 }};
    startCountdown();
    @endif

    function stopPolling() {
        pollStopped = true;
        if (pollTimer !== null) clearTimeout(pollTimer);
    }

    function scheduleNext() {
        if (pollStopped) return;
        const jitter = Math.floor(Math.random() * 2000);
        pollTimer = setTimeout(refresh, pollDelay + jitter);
    }

    function showExpiredOverlay(available) {
        const overlay = document.createElement('div');
        overlay.style.cssText = 'position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;padding:1rem;background:rgba(0,0,0,0.75);backdrop-filter:blur(6px)';
        if (available) {
            overlay.innerHTML = `
                <div style="max-width:420px;width:100%;text-align:center;border:1px solid rgba(255,255,255,0.12);border-radius:1.5rem;padding:3rem 2rem;background:rgba(10,10,10,0.95)">
                    <p style="font-size:3rem">⏰</p>
                    <h2 style="margin-top:1.25rem;font-size:1.75rem;font-weight:700;font-family:inherit">Waktu Giliran Anda Habis</h2>
                    <p style="margin-top:1rem;font-size:0.875rem;line-height:1.6;color:rgba(255,255,255,0.6)">
                        Waktu 5 menit untuk melakukan checkout telah habis. Kamu bisa mengambil antrian ulang dan mencoba kembali.
                    </p>
                    <a href="${ticketWarUrl}" style="display:inline-block;margin-top:2rem;padding:0.75rem 2rem;border-radius:9999px;background:#D7BD72;color:#3d3d1a;font-weight:600;text-decoration:none">
                        Ambil Antrian Ulang
                    </a>
                </div>`;
        } else {
            overlay.innerHTML = `
                <div style="max-width:420px;width:100%;text-align:center;border:1px solid rgba(255,255,255,0.12);border-radius:1.5rem;padding:3rem 2rem;background:rgba(10,10,10,0.95)">
                    <p style="font-size:3rem">🙏</p>
                    <h2 style="margin-top:1.25rem;font-size:1.75rem;font-weight:700;font-family:inherit">Mohon Maaf, Tiket Sudah Habis Terjual</h2>
                    <p style="margin-top:1rem;font-size:0.875rem;line-height:1.6;color:rgba(255,255,255,0.6)">
                        Seluruh kuota tiket telah terpenuhi. Terima kasih atas antusiasme dan dukunganmu.
                    </p>
                    <a href="${homeUrl}" style="display:inline-block;margin-top:2rem;padding:0.75rem 2rem;border-radius:9999px;background:#D7BD72;color:#3d3d1a;font-weight:600;text-decoration:none">
                        Kembali ke Halaman Utama
                    </a>
                </div>`;
        }
        document.body.appendChild(overlay);
    }

    function tickCountdown() {
        if (!expiresAt) return;
        const remaining = Math.max(0, expiresAt - Date.now());
        const secs      = Math.ceil(remaining / 1000);
        const mins      = Math.floor(secs / 60);
        const s         = secs % 60;

        display.textContent = mins + ':' + String(s).padStart(2, '0');

        const fraction = totalMs > 0 ? remaining / totalMs : 0;
        ring.style.strokeDashoffset = circumference * (1 - fraction);

        if (remaining <= 0) {
            ring.style.stroke = '#ef4444';
            display.style.color = '#ef4444';
            timerLabel.textContent = 'waktu habis!';
            timerBar.style.borderColor = 'rgba(239,68,68,0.4)';
            clearInterval(countdownTimer);
            fetch(availabilityUrl)
                .then(r => r.json())
                .then(data => showExpiredOverlay(data.available))
                .catch(() => showExpiredOverlay(false));
            return;
        }

        if (secs <= 60) {
            ring.style.stroke = '#ef4444';
            display.style.color = '#ef4444';
            timerBar.style.borderColor = 'rgba(239,68,68,0.4)';
        } else if (secs <= 120) {
            ring.style.stroke = '#f97316';
            display.style.color = '#f97316';
            timerBar.style.borderColor = 'rgba(249,115,22,0.4)';
        }
    }

    function startCountdown() {
        admitTimer.style.display = '';
        tickCountdown();
        countdownTimer = setInterval(tickCountdown, 1000);
    }

    function onAdmitted() {
        heading.textContent = 'Giliranmu Telah Tiba!';
        sub.textContent = 'Silakan klik tombol di bawah ini sekarang juga untuk memilih dan memesan tiket Anda.';
        statusEl.textContent = 'Giliranmu telah tiba!';
        link.classList.remove('hidden');
        pos.textContent = '—';
        stopPolling();

        // Start a fresh timer from the moment the user sees the notification,
        // not from when the server admitted them (which could be polling-delay seconds earlier).
        totalMs   = {{ config('ticketwar.access_minutes') * 60 * 1000 }};
        expiresAt = Date.now() + totalMs;
        startCountdown();
    }

    @if(auth()->check())
    window.Echo?.private('users.{{ auth()->id() }}').listen('.queue.status.updated', (d) => {
        if (d.status === 'admitted') {
            onAdmitted();
        }
    });
    @endif

    async function refresh() {
        if (pollStopped || inFlight) return;
        inFlight = true;

        try {
            const response = await fetch(endpoint, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                cache: 'no-store'
            });

            if (!response.ok) {
                if (response.status === 401 || response.status === 403 || response.status === 404) {
                    stopPolling();
                    return;
                }
                pollDelay = Math.min(pollDelay * 1.5, 15000);
                return;
            }

            const data = await response.json();

            pos.textContent = data.position ?? '—';

            statusEl.textContent =
                data.status === 'admitted'  ? 'Giliranmu telah tiba!' :
                data.status === 'completed' ? 'Tiket dikonfirmasi' :
                data.status === 'expired'   ? 'Aksesmu telah berakhir' :
                'Sedang menunggu giliran…';

            if (data.status === 'admitted') {
                onAdmitted();
                return;
            }

            if (data.status === 'expired' || data.status === 'completed') {
                stopPolling();
                return;
            }

            pollDelay = Math.min(pollDelay + 2000, 15000);

        } catch (error) {
            pollDelay = Math.min(pollDelay * 1.5, 15000);
        } finally {
            inFlight = false;
            scheduleNext();
        }
    }

    scheduleNext();
})();
</script>
@endsection
