@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-lg py-12">
    <p class="text-xs uppercase tracking-[.3em] text-gold">Join the experience</p>
    <h1 class="mt-3 font-display text-5xl">Create Account</h1>

    @if ($errors->any())
        <div role="alert" aria-live="polite" class="mt-6 rounded-lg border border-red-400/50 bg-red-950/30 p-4 text-sm text-red-200">
            <p class="font-semibold">We couldn't create your account. Please check the following:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="mt-8 space-y-4">
        @csrf

        @foreach (['name' => 'Full name', 'email' => 'Email address', 'phone' => 'Phone number'] as $field => $label)
            <div>
                <label for="{{ $field }}" class="block text-sm">{{ $label }}</label>
                <input
                    id="{{ $field }}"
                    name="{{ $field }}"
                    value="{{ old($field) }}"
                    type="{{ $field === 'email' ? 'email' : 'text' }}"
                    class="form-input mt-2 w-full @error($field) border-red-400 @enderror"
                    @if ($field !== 'phone') required @endif
                    @if ($field === 'email') autocomplete="email" @endif
                >
                @error($field)
                    <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                @enderror
            </div>
        @endforeach

        {{-- Password with eye toggle --}}
        <div>
            <label for="password" class="block text-sm">Password</label>
            <div style="position:relative;margin-top:0.5rem">
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    aria-describedby="password-error password-hint"
                    class="form-input w-full @error('password') border-red-400 @enderror"
                    style="padding-right:2.75rem"
                >
                <button type="button" onclick="togglePassword('password', 'eye-password')" tabindex="-1"
                    style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);background:none;border:none;padding:0;cursor:pointer;color:rgba(255,255,255,0.4);line-height:0">
                    <svg id="eye-password" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:20px;height:20px">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </button>
            </div>
            <p id="password-hint" class="mt-2 text-xs text-cream/60">
                Use a password that meets the security requirements shown if validation fails.
            </p>
            @error('password')
                <p id="password-error" role="alert" class="mt-1 text-sm text-red-300">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm password with eye toggle --}}
        <div>
            <label for="password_confirmation" class="block text-sm">Confirm password</label>
            <div style="position:relative;margin-top:0.5rem">
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="form-input w-full @error('password') border-red-400 @enderror"
                    style="padding-right:2.75rem"
                >
                <button type="button" onclick="togglePassword('password_confirmation', 'eye-confirm')" tabindex="-1"
                    style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);background:none;border:none;padding:0;cursor:pointer;color:rgba(255,255,255,0.4);line-height:0">
                    <svg id="eye-confirm" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:20px;height:20px">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- ID document upload --}}
        <div class="rounded-2xl border border-gold/20 p-5" style="background:rgba(0,0,0,0.45)">
            <label class="block text-sm font-semibold" for="id_proof">
                ID document <span class="text-gold">*</span>
                <span class="font-normal text-cream/40">(KTP / SIM / Passport)</span>
            </label>
            <p class="mt-1 text-xs text-cream/55">Upload a photo of your identity document. Accepted: JPG, PNG, WebP, PDF — max 25 MB.</p>
            <div class="mt-2 flex items-center gap-3">
                <label for="id_proof" class="cursor-pointer rounded-lg border border-cream/25 px-3 py-1.5 text-xs font-medium text-cream/70 hover:border-gold/60 hover:text-gold" style="background:rgba(0,0,0,0.3)">Choose file</label>
                <span id="id-proof-label" class="text-xs text-cream/45 truncate">No file chosen</span>
                <input id="id_proof" name="id_proof" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" class="sr-only" required>
            </div>
            <div id="id-proof-preview" style="display:none" class="mt-3">
                <img id="id-proof-preview-img" src="" alt="ID preview" class="max-h-48 rounded-xl object-contain">
            </div>
            <p id="id-proof-error" style="display:none" class="mt-2 text-sm text-red-300">Please upload your ID document.</p>
            @error('id_proof')
                <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
            @enderror

            <div class="mt-4">
                <label class="block text-sm font-semibold" for="nik">
                    NIK <span class="text-gold">*</span>
                    <span class="font-normal text-cream/40">(16-digit ID number)</span>
                </label>
                <p class="mt-1 text-xs text-cream/55">Your 16-digit National ID number from your KTP.</p>
                <input id="nik" name="nik" type="text" inputmode="numeric" maxlength="16" value="{{ old('nik') }}"
                    placeholder="0000000000000000"
                    class="mt-2 w-full rounded-xl border border-cream/20 px-4 py-3 font-mono text-sm text-cream placeholder-cream/30 focus:border-gold focus:outline-none @error('nik') border-red-400 @enderror"
                    style="background:rgba(0,0,0,0.4)" required>
                @error('nik')
                    <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <button type="submit" class="w-full rounded-full bg-gold px-6 py-3 font-semibold text-olive">
            Create account
        </button>
    </form>

    <p class="mt-6 text-sm text-cream/60">
        Already registered? <a class="text-gold" href="{{ route('login') }}">Login</a>
    </p>
</div>

<script>
function togglePassword(inputId, eyeId) {
    const input = document.getElementById(inputId);
    const eye   = document.getElementById(eyeId);
    const show  = input.type === 'password';
    input.type  = show ? 'text' : 'password';
    eye.style.opacity = show ? '1' : '0.4';
}

// ID proof preview
const idInput      = document.getElementById('id_proof');
const idLabel      = document.getElementById('id-proof-label');
const idPreview    = document.getElementById('id-proof-preview');
const idPreviewImg = document.getElementById('id-proof-preview-img');

idInput.addEventListener('change', function () {
    if (this.files && this.files.length > 0) {
        const file = this.files[0];
        idLabel.textContent = file.name;
        document.getElementById('id-proof-error').style.display = 'none';
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => { idPreviewImg.src = e.target.result; idPreview.style.display = 'block'; };
            reader.readAsDataURL(file);
        } else {
            idPreview.style.display = 'none';
        }
    } else {
        idLabel.textContent = 'No file chosen';
        idPreview.style.display = 'none';
    }
});

// NIK — digits only
document.getElementById('nik').addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 16);
});
</script>
@endsection
