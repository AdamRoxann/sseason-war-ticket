@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-md py-10">
    <div class="rounded-3xl border border-gold/20 p-8" style="background:rgba(0,0,0,0.55)">
        <p class="text-xs uppercase tracking-[.25em] text-gold">SS Fashion Show 2026 — Bazaar</p>
        <h1 class="mt-3 font-display text-3xl">Daftarkan Akun</h1>
        <p class="mt-2 text-sm text-cream/55">Tiket Anda sudah disiapkan. Lengkapi data di bawah untuk mendapatkan QR tiket.</p>

        @if($signup->ktp_path)
        <div class="mt-5">
            <p class="mb-1 text-xs text-cream/50">Foto KTP yang diambil oleh panitia</p>
            <img src="{{ Storage::url($signup->ktp_path) }}" alt="KTP" class="w-full rounded-xl object-contain max-h-48 border border-cream/10">
        </div>
        @endif

        <div class="mt-5 rounded-xl border border-gold/20 bg-gold/5 px-4 py-3 text-sm text-cream/70">
            <p>Nama: <strong class="text-cream">{{ $signup->name }}</strong></p>
            @if($signup->nik)
            <p class="mt-1 font-mono text-xs">NIK: {{ $signup->nik }}</p>
            @endif
        </div>

        @if($errors->any())
        <div class="mt-4 rounded-xl border border-red-400/30 bg-red-900/20 p-3 text-sm text-red-300">
            @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('bazaar-signup.register', $code) }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-xs text-cream/60">Nama lengkap</label>
                <input name="name" class="form-input w-full" value="{{ old('name', $signup->name) }}" required>
            </div>
            <div>
                <label class="mb-1 block text-xs text-cream/60">NIK (16 digit)</label>
                <input name="nik" class="form-input w-full font-mono" inputmode="numeric" maxlength="16" value="{{ old('nik', $signup->nik) }}" required>
            </div>
            <div>
                <label class="mb-1 block text-xs text-cream/60">Email</label>
                <input name="email" type="email" class="form-input w-full" value="{{ old('email', $signup->email) }}" required>
            </div>
            <div>
                <label class="mb-1 block text-xs text-cream/60">No. telepon <span class="text-cream/35">(opsional)</span></label>
                <input name="phone" class="form-input w-full" value="{{ old('phone') }}">
            </div>
            <div>
                <label class="mb-1 block text-xs text-cream/60">Password</label>
                <div style="position:relative">
                    <input id="pw" name="password" type="password" class="form-input w-full" style="padding-right:2.75rem" required>
                    <button type="button" onclick="togglePw('pw','eye1')" tabindex="-1" style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:rgba(244,236,215,0.4);padding:0;line-height:1">
                        <svg id="eye1" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>
            <div>
                <label class="mb-1 block text-xs text-cream/60">Konfirmasi password</label>
                <div style="position:relative">
                    <input id="pw2" name="password_confirmation" type="password" class="form-input w-full" style="padding-right:2.75rem" required>
                    <button type="button" onclick="togglePw('pw2','eye2')" tabindex="-1" style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:rgba(244,236,215,0.4);padding:0;line-height:1">
                        <svg id="eye2" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>
            <button type="submit" class="w-full rounded-full bg-gold py-3 font-semibold text-olive">Daftar & Dapatkan Tiket</button>
        </form>
    </div>
</div>
<script>
function togglePw(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    const show  = input.type === 'password';
    input.type  = show ? 'text' : 'password';
    icon.style.color = show ? 'rgba(244,236,215,0.75)' : 'rgba(244,236,215,0.4)';
}
</script>
@endsection
