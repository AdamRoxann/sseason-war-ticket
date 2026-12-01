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
</div>
@endsection
