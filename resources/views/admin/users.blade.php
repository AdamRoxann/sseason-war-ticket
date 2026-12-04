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
            <option value="verified"   {{ request('status') === 'verified'   ? 'selected' : '' }}>Verified</option>
            <option value="adjusted"   {{ request('status') === 'adjusted'   ? 'selected' : '' }}>Adjusted</option>
            <option value="unverified" {{ request('status') === 'unverified' ? 'selected' : '' }}>Unverified</option>
            <option value="none"       {{ request('status') === 'none'       ? 'selected' : '' }}>No Status</option>
        </select>
        <button class="rounded-xl bg-gold px-5 font-semibold text-olive">Search</button>
        <span class="self-center text-sm text-cream/50">{{ number_format($users->total()) }} result{{ $users->total() === 1 ? '' : 's' }}</span>
    </form>

    <div class="mt-6 overflow-x-auto rounded-2xl border border-cream/10">
        <table class="w-full text-left text-sm">
            <thead class="text-cream/60" style="background:rgba(0,0,0,0.65)">
                <tr>
                    <th class="p-4">Name</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Phone</th>
                    <th class="p-4">NIK</th>
                    <th class="p-4">KTP</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Tickets</th>
                    <th class="p-4">Role</th>
                    <th class="p-4">Joined</th>
                    <th class="p-4"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr class="border-t border-cream/10">
                    <td class="p-4">{{ $user->name }}</td>
                    <td class="p-4">{{ $user->email }}</td>
                    <td class="p-4">{{ $user->phone ?: '—' }}</td>
                    <td class="p-4 font-mono text-xs">{{ $user->nik ?: '—' }}</td>
                    <td class="p-4">
                        @if($user->id_proof_path)
                            @php $ktpExt = strtolower(pathinfo($user->id_proof_path, PATHINFO_EXTENSION)); @endphp
                            @if($ktpExt === 'pdf')
                                <a href="{{ Storage::disk('public')->url($user->id_proof_path) }}"
                                   target="_blank"
                                   class="rounded-lg bg-cream/10 px-3 py-1 text-xs text-cream/70 hover:bg-gold/20 hover:text-gold">
                                    View PDF
                                </a>
                            @else
                                <button type="button"
                                    class="ktp-btn rounded-lg bg-cream/10 px-3 py-1 text-xs text-cream/70 hover:bg-gold/20 hover:text-gold"
                                    data-url="{{ Storage::disk('public')->url($user->id_proof_path) }}"
                                    data-name="{{ $user->name }}"
                                    data-nik="{{ $user->nik ?? '' }}"
                                    data-id="{{ $user->id }}"
                                    data-status="{{ $user->ktp_status ?? '' }}">
                                    Lihat KTP
                                </button>
                            @endif
                        @else
                            <span class="text-cream/30 text-xs">—</span>
                        @endif
                    </td>
                    <td class="p-4" id="ktp-status-cell-{{ $user->id }}">
                        @if($user->ktp_status === 'verified')
                            <span class="rounded-full px-2 py-0.5 text-xs font-semibold" style="background:rgba(74,222,128,0.15);color:#4ade80">Verified</span>
                        @elseif($user->ktp_status === 'adjusted')
                            <span class="rounded-full px-2 py-0.5 text-xs font-semibold" style="background:rgba(251,191,36,0.15);color:#fbbf24">Adjusted</span>
                        @elseif($user->ktp_status === 'unverified')
                            <span class="rounded-full px-2 py-0.5 text-xs font-semibold" style="background:rgba(239,68,68,0.15);color:#f87171">Unverified</span>
                        @else
                            <span class="text-cream/30 text-xs">—</span>
                        @endif
                    </td>
                    <td class="p-4">{{ $user->tickets_count }}</td>
                    <td class="p-4">{{ $user->is_admin ? 'Admin' : 'Attendee' }}</td>
                    <td class="p-4">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="p-4">
                        <div style="display:flex;flex-direction:column;gap:0.35rem;min-width:90px">
                            @if($user->email !== 'admin@admin.com')
                                <a href="{{ route('admin.users.edit', $user) }}" class="rounded-lg bg-gold/20 px-3 py-1 text-xs text-gold hover:bg-gold/30 text-center">Edit</a>
                            @endif
                            @if($user->id_proof_path && strtolower(pathinfo($user->id_proof_path, PATHINFO_EXTENSION)) === 'pdf')
                                <button type="button"
                                    class="pdf-ktp-status-btn rounded-lg px-3 py-1 text-xs font-semibold text-center"
                                    style="border:1px solid rgba(74,222,128,0.4);background:rgba(74,222,128,0.08);color:#4ade80;cursor:pointer"
                                    data-id="{{ $user->id }}"
                                    data-action="verified">✓ Verified</button>
                                <button type="button"
                                    class="pdf-ktp-status-btn rounded-lg px-3 py-1 text-xs font-semibold text-center"
                                    style="border:1px solid rgba(239,68,68,0.4);background:rgba(239,68,68,0.08);color:#f87171;cursor:pointer"
                                    data-id="{{ $user->id }}"
                                    data-action="unverified">✗ Unverified</button>
                            @endif
                            @if($user->email === 'admin@admin.com' && !$user->id_proof_path)
                                <span class="text-cream/20 text-xs">—</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" class="p-4">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $users->links() }}</div>
</div>

{{-- KTP lightbox modal --}}
<div id="ktp-modal" onclick="closeKtp()" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.88);backdrop-filter:blur(6px);align-items:center;justify-content:center;padding:1rem">
    <button id="ktp-prev" onclick="event.stopPropagation();ktpNav(-1)" style="display:none;position:absolute;left:1rem;top:50%;transform:translateY(-50%);background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:#f4ecd7;font-size:1.5rem;cursor:pointer;padding:0.5rem 0.9rem;border-radius:0.75rem;z-index:1">‹</button>
    <button id="ktp-next" onclick="event.stopPropagation();ktpNav(1)"  style="display:none;position:absolute;right:1rem;top:50%;transform:translateY(-50%);background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:#f4ecd7;font-size:1.5rem;cursor:pointer;padding:0.5rem 0.9rem;border-radius:0.75rem;z-index:1">›</button>
    <div onclick="event.stopPropagation()" style="max-width:620px;width:100%;background:rgba(20,20,10,0.98);border:1px solid rgba(215,189,114,0.2);border-radius:1.25rem;overflow:hidden">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid rgba(255,255,255,0.08)">
            <div>
                <p id="ktp-name" style="font-size:0.875rem;font-weight:600;color:#f4ecd7"></p>
                <div style="display:flex;align-items:center;gap:0.5rem;margin-top:4px">
                    <span id="ktp-nik" style="font-size:0.72rem;font-family:monospace;color:#d7bd72"></span>
                    <span id="ktp-counter" style="font-size:0.7rem;color:rgba(244,236,215,0.4)"></span>
                </div>
            </div>
            <div style="display:flex;gap:0.5rem;align-items:center">
                <button onclick="rotateKtpModal(-90)" style="background:rgba(255,255,255,0.07);border:none;color:rgba(244,236,215,0.6);font-size:1rem;cursor:pointer;padding:0.3rem 0.6rem;border-radius:0.5rem">↺</button>
                <button onclick="rotateKtpModal(90)"  style="background:rgba(255,255,255,0.07);border:none;color:rgba(244,236,215,0.6);font-size:1rem;cursor:pointer;padding:0.3rem 0.6rem;border-radius:0.5rem">↻</button>
                <button onclick="closeKtp()" style="background:none;border:none;color:rgba(244,236,215,0.5);font-size:1.5rem;cursor:pointer;line-height:1;margin-left:0.25rem">&times;</button>
            </div>
        </div>
        <div style="padding:1.25rem">
            <img id="ktp-img" src="" alt="KTP" style="width:100%;border-radius:0.75rem;object-fit:contain;max-height:60vh;transition:transform 0.3s ease">
            <div style="display:flex;gap:0.75rem;margin-top:1rem">
                <button onclick="setKtpStatus('verified')"   style="flex:1;padding:0.6rem 1rem;border-radius:0.75rem;border:1px solid rgba(74,222,128,0.4);background:rgba(74,222,128,0.1);color:#4ade80;font-size:0.8rem;font-weight:600;cursor:pointer" id="btn-verified">✓ Verified</button>
                <button onclick="setKtpStatus('unverified')" style="flex:1;padding:0.6rem 1rem;border-radius:0.75rem;border:1px solid rgba(239,68,68,0.4);background:rgba(239,68,68,0.1);color:#f87171;font-size:0.8rem;font-weight:600;cursor:pointer" id="btn-unverified">✗ Unverified</button>
                <a id="ktp-edit-link" href="#" style="flex:1;padding:0.6rem 1rem;border-radius:0.75rem;border:1px solid rgba(215,189,114,0.3);background:rgba(215,189,114,0.1);color:#d7bd72;font-size:0.8rem;font-weight:600;cursor:pointer;text-align:center;text-decoration:none">✎ Edit User</a>
            </div>
            <p id="ktp-status-msg" style="margin-top:0.5rem;font-size:0.75rem;color:#d7bd72;text-align:center;min-height:1.2em"></p>
        </div>
    </div>
</div>

<script>
var _ktpItems    = [];
var _ktpIndex    = 0;
var _ktpRotation = 0;

var _ktpBtns = Array.from(document.querySelectorAll('.ktp-btn'));
_ktpItems = _ktpBtns.map(function (btn) {
    return { url: btn.dataset.url, name: btn.dataset.name, nik: btn.dataset.nik, userId: btn.dataset.id, status: btn.dataset.status };
});
_ktpBtns.forEach(function (btn, idx) {
    btn.addEventListener('click', function () { openKtp(idx); });
});

function openKtp(idx) {
    _ktpIndex    = idx;
    _ktpRotation = 0;
    var item = _ktpItems[idx];
    document.getElementById('ktp-img').src = item.url;
    document.getElementById('ktp-img').style.transform = 'rotate(0deg)';
    document.getElementById('ktp-name').textContent    = 'KTP — ' + item.name;
    document.getElementById('ktp-nik').textContent     = item.nik ? 'NIK: ' + item.nik : '';
    document.getElementById('ktp-counter').textContent = _ktpItems.length > 1 ? (idx + 1) + ' / ' + _ktpItems.length : '';
    document.getElementById('ktp-edit-link').href      = '/admin/users/' + item.userId + '/edit';
    document.getElementById('ktp-status-msg').textContent = item.status ? 'Status: ' + item.status : '';
    highlightStatus(item.status);
    document.getElementById('ktp-prev').style.display = _ktpItems.length > 1 ? 'block' : 'none';
    document.getElementById('ktp-next').style.display = _ktpItems.length > 1 ? 'block' : 'none';
    document.getElementById('ktp-modal').style.display = 'flex';
}

function ktpNav(dir) {
    _ktpIndex = (_ktpIndex + dir + _ktpItems.length) % _ktpItems.length;
    openKtp(_ktpIndex);
    var idx = _ktpIndex;
    var userId = _ktpItems[idx].userId;
    fetch('/admin/users/' + userId + '/ktp-status', { headers: { 'Accept': 'application/json' } })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (idx !== _ktpIndex) return; // navigated again, discard
            var liveStatus = data.ktp_status ?? '';
            if (liveStatus === _ktpItems[idx].status) return;
            _ktpItems[idx].status = liveStatus;
            _ktpBtns[idx].dataset.status = liveStatus;
            highlightStatus(liveStatus);
            var msg = document.getElementById('ktp-status-msg');
            msg.textContent = liveStatus ? 'Status: ' + liveStatus : '';
            var cell = document.getElementById('ktp-status-cell-' + userId);
            if (cell) cell.innerHTML = _ktpBadgeHtml(liveStatus);
        })
        .catch(function () {});
}

function rotateKtpModal(deg) {
    _ktpRotation = (_ktpRotation + deg + 360) % 360;
    document.getElementById('ktp-img').style.transform = 'rotate(' + _ktpRotation + 'deg)';
}

function highlightStatus(status) {
    document.getElementById('btn-verified').style.opacity   = status === 'verified'   ? '1' : '0.5';
    document.getElementById('btn-unverified').style.opacity = status === 'unverified' ? '1' : '0.5';
}

function setKtpStatus(status) {
    var userId = _ktpItems[_ktpIndex] ? _ktpItems[_ktpIndex].userId : null;
    if (!userId) return;
    var msg = document.getElementById('ktp-status-msg');
    msg.textContent = 'Saving…';
    fetch('/admin/users/' + userId + '/ktp-status', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ status: status })
    })
    .then(function (r) { return r.json().catch(function () { return { success: false }; }); })
    .then(function (data) {
        if (data.success) {
            msg.textContent = '✓ Status diperbarui: ' + status;
            _ktpItems[_ktpIndex].status = status;
            _ktpBtns[_ktpIndex].dataset.status = status;
            highlightStatus(status);
            var cell = document.getElementById('ktp-status-cell-' + userId);
            if (cell) cell.innerHTML = _ktpBadgeHtml(status);
        } else {
            msg.textContent = 'Gagal memperbarui status.';
        }
    })
    .catch(function () { msg.textContent = 'Gagal memperbarui status.'; });
}

function _ktpBadgeHtml(status) {
    if (status === 'verified')   return '<span class="rounded-full px-2 py-0.5 text-xs font-semibold" style="background:rgba(74,222,128,0.15);color:#4ade80">Verified</span>';
    if (status === 'adjusted')   return '<span class="rounded-full px-2 py-0.5 text-xs font-semibold" style="background:rgba(251,191,36,0.15);color:#fbbf24">Adjusted</span>';
    if (status === 'unverified') return '<span class="rounded-full px-2 py-0.5 text-xs font-semibold" style="background:rgba(239,68,68,0.15);color:#f87171">Unverified</span>';
    return '<span class="text-cream/30 text-xs">—</span>';
}

function closeKtp() {
    document.getElementById('ktp-modal').style.display = 'none';
    document.getElementById('ktp-img').src = '';
}

document.addEventListener('keydown', function (e) {
    if (document.getElementById('ktp-modal').style.display !== 'flex') return;
    if (e.key === 'Escape')      closeKtp();
    if (e.key === 'ArrowLeft')   ktpNav(-1);
    if (e.key === 'ArrowRight')  ktpNav(1);
});

document.querySelectorAll('.pdf-ktp-status-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var userId = btn.dataset.id;
        var status = btn.dataset.action;
        fetch('/admin/users/' + userId + '/ktp-status', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ status: status })
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.success) {
                var cell = document.getElementById('ktp-status-cell-' + userId);
                if (cell) cell.innerHTML = _ktpBadgeHtml(status);
            }
        });
    });
});
</script>
@endsection
