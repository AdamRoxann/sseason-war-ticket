@extends('layouts.app')
@section('content')
<div class="py-10 max-w-2xl">
    <p class="text-xs uppercase tracking-[.3em] text-gold">Admin</p>
    <h1 class="mt-3 font-display text-5xl">Settings</h1>

    @if(session('success'))
        <div class="mt-6 rounded-xl border border-green-500/30 bg-green-500/10 px-5 py-4 text-sm text-green-300">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-8">
        @csrf

        <div class="rounded-2xl border border-cream/10 p-8" style="background:rgba(0,0,0,0.55)">
            <h2 class="text-lg font-semibold text-cream mb-6">Contact & Notifications</h2>

            <div>
                <label class="block text-sm font-semibold text-cream/70 mb-2" for="admin_wa_number">
                    Admin WhatsApp Number
                </label>
                <p class="text-xs text-cream/40 mb-3">Include country code, e.g. +628123456789. Used in confirmation emails sent to attendees.</p>
                <input
                    id="admin_wa_number"
                    type="text"
                    name="admin_wa_number"
                    value="{{ old('admin_wa_number', $settings['admin_wa_number']) }}"
                    placeholder="+628123456789"
                    class="form-input"
                    style="max-width:320px"
                >
                @error('admin_wa_number')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="rounded-full bg-gold px-6 py-3 font-semibold text-olive">
                Save Settings
            </button>
        </div>
    </form>

    {{-- KTP Gate Toggle --}}
    <div class="mt-6 rounded-2xl border border-cream/10 p-8" style="background:rgba(0,0,0,0.55)">
        <h2 class="text-lg font-semibold text-cream mb-2">KTP Verification Gate</h2>
        <p class="text-sm text-cream/50 mb-6">When <strong class="text-cream/70">ON</strong>, users must have a Verified or Adjusted KTP status to enter the ticket war. When <strong class="text-cream/70">OFF</strong>, anyone can enter regardless of KTP status and the popup will not be shown.</p>

        <div style="display:flex;align-items:center;gap:1rem">
            <button id="ktp-gate-toggle"
                onclick="toggleKtpGate()"
                data-enabled="{{ $settings['require_ktp_verification'] }}"
                style="position:relative;display:inline-flex;align-items:center;width:56px;height:30px;border-radius:9999px;border:none;cursor:pointer;transition:background 0.25s;flex-shrink:0;background:{{ $settings['require_ktp_verification'] === '1' ? '#d7bd72' : 'rgba(255,255,255,0.12)' }}">
                <span id="ktp-gate-knob" style="position:absolute;width:22px;height:22px;border-radius:50%;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,0.4);transition:left 0.25s;left:{{ $settings['require_ktp_verification'] === '1' ? '30px' : '4px' }}"></span>
            </button>
            <div>
                <p id="ktp-gate-label" class="text-sm font-semibold {{ $settings['require_ktp_verification'] === '1' ? 'text-gold' : 'text-cream/40' }}">
                    {{ $settings['require_ktp_verification'] === '1' ? 'ON — KTP verification required' : 'OFF — All users can enter' }}
                </p>
            </div>
        </div>
        <p id="ktp-gate-msg" class="mt-3 text-xs text-cream/40 min-h-[1rem]"></p>
    </div>

    {{-- KTP Reupload Toggle --}}
    <div class="mt-6 rounded-2xl border border-cream/10 p-8" style="background:rgba(0,0,0,0.55)">
        <h2 class="text-lg font-semibold text-cream mb-2">KTP Reupload for Unverified Users</h2>
        <p class="text-sm text-cream/50 mb-6">When <strong class="text-cream/70">ON</strong>, users with <strong class="text-cream/70">Unverified</strong> KTP status will see the reupload modal on the war page. When <strong class="text-cream/70">OFF</strong>, the modal is hidden and they can proceed normally.</p>

        <div style="display:flex;align-items:center;gap:1rem">
            <button id="ktp-reupload-toggle"
                onclick="toggleKtpReupload()"
                data-enabled="{{ $settings['allow_ktp_reupload'] }}"
                style="position:relative;display:inline-flex;align-items:center;width:56px;height:30px;border-radius:9999px;border:none;cursor:pointer;transition:background 0.25s;flex-shrink:0;background:{{ $settings['allow_ktp_reupload'] === '1' ? '#d7bd72' : 'rgba(255,255,255,0.12)' }}">
                <span id="ktp-reupload-knob" style="position:absolute;width:22px;height:22px;border-radius:50%;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,0.4);transition:left 0.25s;left:{{ $settings['allow_ktp_reupload'] === '1' ? '30px' : '4px' }}"></span>
            </button>
            <div>
                <p id="ktp-reupload-label" class="text-sm font-semibold {{ $settings['allow_ktp_reupload'] === '1' ? 'text-gold' : 'text-cream/40' }}">
                    {{ $settings['allow_ktp_reupload'] === '1' ? 'ON — Reupload modal shown to unverified users' : 'OFF — Unverified users proceed without modal' }}
                </p>
            </div>
        </div>
        <p id="ktp-reupload-msg" class="mt-3 text-xs text-cream/40 min-h-[1rem]"></p>
    </div>

    {{-- KTP Open Blast --}}
    <div class="mt-6 rounded-2xl border border-cream/10 p-8" style="background:rgba(0,0,0,0.55)">
        <h2 class="text-lg font-semibold text-cream mb-2">Blast Email — War Tiket Terbuka</h2>
        <p class="text-sm text-cream/50 mb-2">Kirim email ke semua user yang <strong class="text-cream/70">belum verified / adjusted</strong> untuk memberitahu mereka bisa mencoba war tiket kembali.</p>
        <p id="blast-recipient-count" class="text-xs text-gold mb-6">Estimasi penerima: <strong>{{ \App\Models\User::where('is_admin', false)->where(function($q){$q->whereNull('ktp_status')->orWhere('ktp_status','unverified');})->count() }} users</strong></p>

        <div class="flex flex-wrap gap-3">
            <button type="button" onclick="sendBlast(true)"
                class="rounded-full border border-gold/40 px-5 py-2.5 text-sm font-semibold text-gold hover:bg-gold/10">
                Kirim Sample ke traceursdump4@gmail.com
            </button>
            <button type="button" onclick="sendBlast(false)"
                class="rounded-full bg-gold px-5 py-2.5 text-sm font-semibold text-olive hover:bg-[#ead59b]"
                id="blast-send-btn">
                Blast ke Semua User
            </button>
        </div>
        <p id="blast-msg" class="mt-3 text-xs text-cream/40 min-h-[1rem]"></p>
    </div>
</div>

<script>
function toggleKtpGate() {
    fetch('{{ route('admin.settings.ktp-gate') }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        const btn   = document.getElementById('ktp-gate-toggle');
        const knob  = document.getElementById('ktp-gate-knob');
        const label = document.getElementById('ktp-gate-label');
        const msg   = document.getElementById('ktp-gate-msg');

        btn.style.background  = data.enabled ? '#d7bd72' : 'rgba(255,255,255,0.12)';
        knob.style.left       = data.enabled ? '30px' : '4px';
        label.textContent     = data.enabled ? 'ON — KTP verification required' : 'OFF — All users can enter';
        label.className       = 'text-sm font-semibold ' + (data.enabled ? 'text-gold' : 'text-cream/40');
        btn.dataset.enabled   = data.enabled ? '1' : '0';
        msg.textContent       = 'Saved at ' + new Date().toLocaleTimeString();
    })
    .catch(function () {
        document.getElementById('ktp-gate-msg').textContent = 'Failed to save. Please try again.';
    });
}

function toggleKtpReupload() {
    fetch('{{ route('admin.settings.ktp-reupload') }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        const btn   = document.getElementById('ktp-reupload-toggle');
        const knob  = document.getElementById('ktp-reupload-knob');
        const label = document.getElementById('ktp-reupload-label');
        const msg   = document.getElementById('ktp-reupload-msg');

        btn.style.background  = data.enabled ? '#d7bd72' : 'rgba(255,255,255,0.12)';
        knob.style.left       = data.enabled ? '30px' : '4px';
        label.textContent     = data.enabled ? 'ON — Reupload modal shown to unverified users' : 'OFF — Unverified users proceed without modal';
        label.className       = 'text-sm font-semibold ' + (data.enabled ? 'text-gold' : 'text-cream/40');
        msg.textContent       = 'Saved at ' + new Date().toLocaleTimeString();
    })
    .catch(function () {
        document.getElementById('ktp-reupload-msg').textContent = 'Failed to save. Please try again.';
    });
}

function sendBlast(preview) {
    const msg = document.getElementById('blast-msg');
    const btn = document.getElementById('blast-send-btn');
    msg.textContent = preview ? 'Mengirim sample...' : 'Mengirim blast...';
    if (!preview) {
        if (!confirm('Kirim blast email ke semua user yang belum verified/adjusted?')) return;
        btn.disabled = true;
        btn.textContent = 'Mengirim...';
        btn.style.opacity = '0.6';
    }
    fetch('{{ route('admin.settings.blast-ktp-open') }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ preview: preview })
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        if (data.preview) {
            msg.textContent = 'Sample dikirim ke traceursdump4@gmail.com.';
        } else {
            msg.textContent = 'Blast berhasil diantrekan ke ' + data.count + ' users.';
            btn.disabled = false;
            btn.textContent = 'Blast ke Semua User';
            btn.style.opacity = '1';
        }
    })
    .catch(function () {
        msg.textContent = 'Gagal mengirim. Coba lagi.';
        if (!preview) { btn.disabled = false; btn.textContent = 'Blast ke Semua User'; btn.style.opacity = '1'; }
    });
}
</script>
@endsection
