@extends('layouts.app')
@section('content')
<div class="py-10">
    <a href="{{ route('admin.dashboard') }}" class="text-sm text-gold">← Admin dashboard</a>
    <h1 class="mt-3 font-display text-5xl">Registered users</h1>

    {{-- Add User Form --}}
    @if(auth()->user()->email === 'admin@admin.com')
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
    @endif

    <form class="mt-6 flex flex-wrap gap-2">
        <input name="q" value="{{ request('q') }}" placeholder="Search name, email, phone or NIK" class="form-input flex-1 min-w-0">
        <select name="status" class="form-input" style="min-width:160px">
            <option value="">All Statuses</option>
            <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Verified</option>
            <option value="adjusted" {{ request('status') === 'adjusted' ? 'selected' : '' }}>Adjusted</option>
            <option value="unverified" {{ request('status') === 'unverified' ? 'selected' : '' }}>Unverified</option>
            <option value="none" {{ request('status') === 'none' ? 'selected' : '' }}>No Status</option>
        </select>
        <button class="rounded-xl bg-gold px-5 font-semibold text-olive">Search</button>
    </form>
    <div class="mt-6 overflow-x-auto rounded-2xl border border-cream/10"><table class="w-full text-left text-sm">
        <thead class="text-cream/60" style="background:rgba(0,0,0,0.65)"><tr><th class="p-4">Name</th><th class="p-4">Email</th><th class="p-4">Phone</th><th class="p-4">NIK</th><th class="p-4">KTP</th><th class="p-4">Status</th><th class="p-4">Tickets</th><th class="p-4">Role</th><th class="p-4">Joined</th><th class="p-4"></th></tr></thead>
        <tbody>@forelse($users as $user)<tr class="border-t border-cream/10"><td class="p-4">{{ $user->name }}</td><td class="p-4">{{ $user->email }}</td><td class="p-4">{{ $user->phone ?: '—' }}</td><td class="p-4 font-mono text-xs">{{ $user->nik ?: '—' }}</td><td class="p-4">@if($user->id_proof_path)<button onclick="showKtp('{{ Storage::disk('public')->url($user->id_proof_path) }}','{{ addslashes($user->name) }}','{{ $user->nik ?: '' }}',{{ $user->id }},'{{ $user->ktp_status }}')" class="rounded-lg bg-cream/10 px-3 py-1 text-xs text-cream/70 hover:bg-gold/20 hover:text-gold">Lihat KTP</button>@else<span class="text-cream/30 text-xs">—</span>@endif</td><td class="p-4" id="ktp-status-cell-{{ $user->id }}">@if($user->ktp_status === 'verified')<span class="rounded-full px-2 py-0.5 text-xs font-semibold" style="background:rgba(74,222,128,0.15);color:#4ade80">Verified</span>@elseif($user->ktp_status === 'adjusted')<span class="rounded-full px-2 py-0.5 text-xs font-semibold" style="background:rgba(251,191,36,0.15);color:#fbbf24">Adjusted</span>@elseif($user->ktp_status === 'unverified')<span class="rounded-full px-2 py-0.5 text-xs font-semibold" style="background:rgba(239,68,68,0.15);color:#f87171">Unverified</span>@else<span class="text-cream/30 text-xs">—</span>@endif</td><td class="p-4">{{ $user->tickets_count }}</td><td class="p-4">{{ $user->is_admin ? 'Admin' : 'Attendee' }}</td><td class="p-4">{{ $user->created_at->format('d M Y') }}</td><td class="p-4">@if($user->email !== 'admin@admin.com')<a href="{{ route('admin.users.edit', $user) }}" class="rounded-lg bg-gold/20 px-3 py-1 text-xs text-gold hover:bg-gold/30">Edit</a>@else<span class="text-cream/20 text-xs">—</span>@endif</td></tr>@empty<tr><td colspan="10" class="p-4">No users found.</td></tr>@endforelse</tbody>
    </table></div>
    <div class="mt-6">{{ $users->links() }}</div>
</div>

{{-- KTP lightbox modal --}}
<div id="ktp-modal" onclick="closeKtp()" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.85);backdrop-filter:blur(6px);display:none;align-items:center;justify-content:center;padding:1rem">
    <div onclick="event.stopPropagation()" style="max-width:600px;width:100%;background:rgba(20,20,10,0.98);border:1px solid rgba(215,189,114,0.2);border-radius:1.25rem;overflow:hidden">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid rgba(255,255,255,0.08)">
            <div>
                <p id="ktp-name" style="font-size:0.875rem;font-weight:600;color:#f4ecd7"></p>
                <p id="ktp-nik" style="font-size:0.75rem;font-family:monospace;color:#d7bd72;margin-top:2px"></p>
            </div>
            <button onclick="closeKtp()" style="background:none;border:none;color:rgba(244,236,215,0.5);font-size:1.5rem;cursor:pointer;line-height:1">&times;</button>
        </div>
        <div style="padding:1.25rem">
            <img id="ktp-img" src="" alt="KTP" style="width:100%;border-radius:0.75rem;object-fit:contain;max-height:60vh">
            <div style="display:flex;gap:0.75rem;margin-top:1rem">
                <button onclick="setKtpStatus('verified')" style="flex:1;padding:0.6rem 1rem;border-radius:0.75rem;border:1px solid rgba(74,222,128,0.4);background:rgba(74,222,128,0.1);color:#4ade80;font-size:0.8rem;font-weight:600;cursor:pointer" id="btn-verified">✓ Verified</button>
                <button onclick="setKtpStatus('unverified')" style="flex:1;padding:0.6rem 1rem;border-radius:0.75rem;border:1px solid rgba(239,68,68,0.4);background:rgba(239,68,68,0.1);color:#f87171;font-size:0.8rem;font-weight:600;cursor:pointer" id="btn-unverified">✗ Unverified</button>
                <a id="ktp-edit-link" href="#" style="flex:1;padding:0.6rem 1rem;border-radius:0.75rem;border:1px solid rgba(215,189,114,0.3);background:rgba(215,189,114,0.1);color:#d7bd72;font-size:0.8rem;font-weight:600;cursor:pointer;text-align:center;text-decoration:none">✎ Edit User</a>
            </div>
            <p id="ktp-status-msg" style="margin-top:0.5rem;font-size:0.75rem;color:rgba(244,236,215,0.4);text-align:center;min-height:1.2em"></p>
        </div>
    </div>
</div>

<script>
let _ktpUserId = null;

function showKtp(url, name, nik, userId, currentStatus) {
    _ktpUserId = userId;
    document.getElementById('ktp-img').src = url;
    document.getElementById('ktp-name').textContent = 'KTP — ' + name;
    document.getElementById('ktp-nik').textContent = nik ? 'NIK: ' + nik : '';
    document.getElementById('ktp-edit-link').href = '/admin/users/' + userId + '/edit';
    document.getElementById('ktp-status-msg').textContent = currentStatus ? 'Status saat ini: ' + currentStatus : '';
    highlightStatus(currentStatus);
    document.getElementById('ktp-modal').style.display = 'flex';
}

function highlightStatus(status) {
    document.getElementById('btn-verified').style.opacity   = status === 'verified'   ? '1' : '0.5';
    document.getElementById('btn-unverified').style.opacity = status === 'unverified' ? '1' : '0.5';
}

function setKtpStatus(status) {
    if (!_ktpUserId) return;
    fetch('/admin/users/' + _ktpUserId + '/ktp-status', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ status })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById('ktp-status-msg').textContent = 'Status diperbarui: ' + status;
            highlightStatus(status);
            const cell = document.getElementById('ktp-status-cell-' + _ktpUserId);
            if (cell) {
                if (status === 'verified') {
                    cell.innerHTML = '<span class="rounded-full px-2 py-0.5 text-xs font-semibold" style="background:rgba(74,222,128,0.15);color:#4ade80">Verified</span>';
                } else if (status === 'adjusted') {
                    cell.innerHTML = '<span class="rounded-full px-2 py-0.5 text-xs font-semibold" style="background:rgba(251,191,36,0.15);color:#fbbf24">Adjusted</span>';
                } else {
                    cell.innerHTML = '<span class="rounded-full px-2 py-0.5 text-xs font-semibold" style="background:rgba(239,68,68,0.15);color:#f87171">Unverified</span>';
                }
            }
        }
    })
    .catch(() => { document.getElementById('ktp-status-msg').textContent = 'Gagal memperbarui status.'; });
}

function closeKtp() {
    document.getElementById('ktp-modal').style.display = 'none';
    document.getElementById('ktp-img').src = '';
    _ktpUserId = null;
}
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeKtp(); });
</script>
@endsection
