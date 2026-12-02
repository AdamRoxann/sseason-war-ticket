@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-lg py-12">
    <p class="text-xs uppercase tracking-[.3em] text-gold">Reset Kata Sandi</p>
    <h1 class="mt-3 font-display text-5xl">Password Baru</h1>

    <form method="POST" action="{{ route('password.store') }}" class="mt-8 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="block text-sm">Alamat Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required
                class="form-input mt-2 w-full @error('email') border-red-400 @enderror">
            @error('email')
                <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm">Password Baru</label>
            <input id="password" name="password" type="password" required
                class="form-input mt-2 w-full @error('password') border-red-400 @enderror">
            @error('password')
                <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm">Konfirmasi Password Baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                class="form-input mt-2 w-full">
        </div>

        <button class="w-full rounded-full bg-gold px-6 py-3 font-semibold text-olive">Reset Password</button>
    </form>
</div>
@endsection
