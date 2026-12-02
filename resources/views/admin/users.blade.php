@extends('layouts.app')
@section('content')
<div class="py-10">
    <a href="{{ route('admin.dashboard') }}" class="text-sm text-gold">← Admin dashboard</a>
    <h1 class="mt-3 font-display text-5xl">Registered users</h1>

    {{-- Add User Form --}}
    <div class="mt-6 rounded-2xl border border-gold/20 p-5" style="background:rgba(0,0,0,0.35)">
        <p class="mb-4 text-sm font-bold text-gold uppercase tracking-widest">Tambah Akun</p>
        @if(session('success'))
            <p class="mb-4 rounded-xl bg-green-900/40 px-4 py-3 text-sm text-green-300">{{ session('success') }}</p>
        @endif
        @if($errors->any())
            <div class="mb-4 rounded-xl border border-red-400/50 bg-red-950/30 p-3 text-sm text-red-200">
                @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
            </div>
        @endif
        <form method="POST" action="{{ route('admin.users.store') }}" class="grid grid-cols-2 gap-3 sm:grid-cols-3">
            @csrf
            <input name="name" placeholder="Nama Lengkap" required class="form-input" value="{{ old('name') }}">
            <input name="email" type="email" placeholder="Email" required class="form-input" value="{{ old('email') }}">
            <input name="phone" placeholder="No. Telepon (opsional)" class="form-input" value="{{ old('phone') }}">
            <input name="password" type="password" placeholder="Password (min. 8 karakter)" required class="form-input">
            <div class="flex items-center gap-3">
                <label class="flex items-center gap-2 cursor-pointer text-sm text-cream/70">
                    <input type="checkbox" name="is_admin" value="1" class="accent-gold w-4 h-4" {{ old('is_admin') ? 'checked' : '' }}>
                    Jadikan Admin
                </label>
            </div>
            <button type="submit" class="rounded-xl bg-gold px-5 py-2 font-semibold text-olive text-sm">Buat Akun</button>
        </form>
    </div>

    <form class="mt-6 flex gap-2"><input name="q" value="{{ request('q') }}" placeholder="Search name, email or phone" class="form-input"><button class="rounded-xl bg-gold px-5 font-semibold text-olive">Search</button></form>
    <div class="mt-6 overflow-x-auto rounded-2xl border border-cream/10"><table class="w-full text-left text-sm">
        <thead class="text-cream/60" style="background:rgba(0,0,0,0.65)"><tr><th class="p-4">Name</th><th class="p-4">Email</th><th class="p-4">Phone</th><th class="p-4">NIK</th><th class="p-4">KTP</th><th class="p-4">Tickets</th><th class="p-4">Role</th><th class="p-4">Joined</th><th class="p-4"></th></tr></thead>
        <tbody>@forelse($users as $user)<tr class="border-t border-cream/10"><td class="p-4">{{ $user->name }}</td><td class="p-4">{{ $user->email }}</td><td class="p-4">{{ $user->phone ?: '—' }}</td><td class="p-4 font-mono text-xs">{{ $user->nik ?: '—' }}</td><td class="p-4">@if($user->id_proof_path)<a href="{{ Storage::disk('public')->url($user->id_proof_path) }}" target="_blank" class="rounded-lg bg-cream/10 px-3 py-1 text-xs text-cream/70 hover:bg-gold/20 hover:text-gold">Lihat KTP</a>@else<span class="text-cream/30 text-xs">—</span>@endif</td><td class="p-4">{{ $user->tickets_count }}</td><td class="p-4">{{ $user->is_admin ? 'Admin' : 'Attendee' }}</td><td class="p-4">{{ $user->created_at->format('d M Y') }}</td><td class="p-4"><a href="{{ route('admin.users.edit', $user) }}" class="rounded-lg bg-gold/20 px-3 py-1 text-xs text-gold hover:bg-gold/30">Edit</a></td></tr>@empty<tr><td colspan="9" class="p-4">No users found.</td></tr>@endforelse</tbody>
    </table></div>
    <div class="mt-6">{{ $users->links() }}</div>
</div>
@endsection
