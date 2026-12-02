@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-lg py-12">
    <p class="text-xs uppercase tracking-[.3em] text-gold">Lupa Kata Sandi</p>
    <h1 class="mt-3 font-display text-5xl">Reset Password</h1>
    <p class="mt-4 text-sm text-cream/60">Masukkan alamat email Anda dan kami akan mengirimkan link untuk mereset password Anda.</p>

    @if(session('status'))
        <div class="mt-6 rounded-xl border border-green-400/40 bg-green-900/30 p-4 text-sm text-green-300">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm">Alamat Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                class="form-input mt-2 w-full @error('email') border-red-400 @enderror">
            @error('email')
                <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
            @enderror
        </div>
        <button class="w-full rounded-full bg-gold px-6 py-3 font-semibold text-olive">Kirim Link Reset Password</button>
    </form>

    <p class="mt-6 text-sm text-cream/60">
        Ingat password Anda? <a class="text-gold" href="{{ route('login') }}">Masuk</a>
    </p>
</div>
@endsection
