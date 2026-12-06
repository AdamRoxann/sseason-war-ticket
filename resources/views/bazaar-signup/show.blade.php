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
                <input name="password" type="password" class="form-input w-full" required>
            </div>
            <div>
                <label class="mb-1 block text-xs text-cream/60">Konfirmasi password</label>
                <input name="password_confirmation" type="password" class="form-input w-full" required>
            </div>
            <button type="submit" class="w-full rounded-full bg-gold py-3 font-semibold text-olive">Daftar & Dapatkan Tiket</button>
        </form>
    </div>
</div>
@endsection
