@extends('layouts.app')
@section('content')
<div class="py-10 mx-auto max-w-lg">
    <a href="{{ route('admin.users') }}" class="text-sm text-gold">← Kembali ke daftar users</a>
    <h1 class="mt-3 font-display text-5xl">Edit User</h1>

    @if(session('success'))
        <p class="mt-6 rounded-xl bg-green-900/40 px-4 py-3 text-sm text-green-300">{{ session('success') }}</p>
    @endif
    @if($errors->any())
        <div class="mt-6 rounded-xl border border-red-400/50 bg-red-950/30 p-3 text-sm text-red-200">
            @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
        </div>
    @endif

    <div class="mt-6 rounded-2xl border border-gold/20 p-6" style="background:rgba(0,0,0,0.35)">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm text-cream/70 mb-1">Nama Lengkap</label>
                <input name="name" required value="{{ old('name', $user->name) }}" class="form-input w-full">
            </div>

            <div>
                <label class="block text-sm text-cream/70 mb-1">Email</label>
                <input name="email" type="email" required value="{{ old('email', $user->email) }}" class="form-input w-full">
            </div>

            <div>
                <label class="block text-sm text-cream/70 mb-1">No. Telepon</label>
                <input name="phone" value="{{ old('phone', $user->phone) }}" class="form-input w-full" placeholder="Opsional">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_admin" value="1" id="is_admin" class="accent-gold w-4 h-4"
                    {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
                <label for="is_admin" class="text-sm text-cream/70 cursor-pointer">Jadikan Admin</label>
            </div>

            <hr class="border-cream/10">

            <p class="text-xs text-cream/50 uppercase tracking-widest">Reset Password — kosongkan jika tidak ingin mengubah</p>

            <div>
                <label class="block text-sm text-cream/70 mb-1">Password Baru</label>
                <input name="password" type="password" class="form-input w-full" placeholder="Min. 8 karakter">
            </div>

            <div>
                <label class="block text-sm text-cream/70 mb-1">Konfirmasi Password Baru</label>
                <input name="password_confirmation" type="password" class="form-input w-full">
            </div>

            <button type="submit" class="w-full rounded-full bg-gold px-6 py-3 font-semibold text-olive">Simpan Perubahan</button>
        </form>
    </div>

    @if($user->id_proof_path || $user->nik)
    <div class="mt-6 rounded-2xl border border-cream/10 p-5" style="background:rgba(0,0,0,0.3)">
        <p class="text-xs uppercase tracking-widest text-cream/40 mb-3">Dokumen Identitas</p>
        @if($user->nik)
            <p class="text-sm text-cream/70 mb-3">NIK: <span class="font-mono text-cream">{{ $user->nik }}</span></p>
        @endif
        @if($user->id_proof_path)
            @php $ext = pathinfo($user->id_proof_path, PATHINFO_EXTENSION); @endphp
            @if(in_array(strtolower($ext), ['jpg','jpeg','png','webp']))
                <img src="{{ Storage::disk('public')->url($user->id_proof_path) }}" alt="KTP {{ $user->name }}" class="max-w-full rounded-xl border border-cream/10">
            @else
                <a href="{{ Storage::disk('public')->url($user->id_proof_path) }}" target="_blank" class="inline-block rounded-lg border border-gold/40 px-4 py-2 text-sm text-gold hover:bg-gold/10">Buka Dokumen (PDF)</a>
            @endif
        @endif
    </div>
    @endif

    <div class="mt-4 text-xs text-cream/40">
        User ID: {{ $user->id }} &middot; Bergabung: {{ $user->created_at->format('d M Y, H:i') }}
    </div>
</div>
@endsection
