@extends('layouts.app')
@section('content')
<div class="py-10 mx-auto max-w-lg">
    <a href="{{ request('from') && str_starts_with(request('from'), '/admin/tickets') ? request('from') : route('admin.users') }}" class="text-sm text-gold">← Kembali</a>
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
            <input type="hidden" name="_from" value="{{ request('from') }}"  >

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

            <div>
                <label class="block text-sm text-cream/70 mb-1">NIK <span class="text-cream/40 font-normal">(16 digit)</span></label>
                <input name="nik" type="text" inputmode="numeric" maxlength="16" value="{{ old('nik', $user->nik) }}" class="form-input w-full font-mono" placeholder="0000000000000000">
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
            @php $ext = strtolower(pathinfo($user->id_proof_path, PATHINFO_EXTENSION)); @endphp
            @if(in_array($ext, ['jpg','jpeg','png','webp']))
                <img id="ktp-preview" src="{{ Storage::disk('public')->url($user->id_proof_path) }}" alt="KTP {{ $user->name }}" class="max-w-full rounded-xl border border-cream/10" style="transition:transform 0.3s ease">
                <div class="mt-3 flex gap-2">
                    <button type="button" onclick="rotateKtp(-90)" class="rounded-lg border border-cream/20 px-3 py-1.5 text-xs text-cream/70 hover:border-gold/50 hover:text-gold" style="background:rgba(0,0,0,0.3)">↺ Putar Kiri</button>
                    <button type="button" onclick="rotateKtp(90)"  class="rounded-lg border border-cream/20 px-3 py-1.5 text-xs text-cream/70 hover:border-gold/50 hover:text-gold" style="background:rgba(0,0,0,0.3)">↻ Putar Kanan</button>
                </div>
                <script>
                let _ktpRotation = 0;
                function rotateKtp(deg) {
                    _ktpRotation = (_ktpRotation + deg + 360) % 360;
                    document.getElementById('ktp-preview').style.transform = 'rotate(' + _ktpRotation + 'deg)';
                }
                </script>
            @else
                <a href="{{ Storage::disk('public')->url($user->id_proof_path) }}" target="_blank" class="inline-block rounded-lg border border-gold/40 px-4 py-2 text-sm text-gold hover:bg-gold/10">Buka Dokumen (PDF)</a>
            @endif
        @endif

        {{-- KTP Status --}}
        <div class="mt-4 pt-4 border-t border-cream/10">
            <p class="text-xs uppercase tracking-widest text-cream/40 mb-3">Status KTP</p>
            <div id="edit-ktp-status-badge" class="mb-3">
                @if($user->ktp_status === 'verified')
                    <span class="rounded-full px-3 py-1 text-xs font-semibold" style="background:rgba(74,222,128,0.15);color:#4ade80">● Verified</span>
                @elseif($user->ktp_status === 'adjusted')
                    <span class="rounded-full px-3 py-1 text-xs font-semibold" style="background:rgba(251,191,36,0.15);color:#fbbf24">● Adjusted</span>
                @elseif($user->ktp_status === 'unverified')
                    <span class="rounded-full px-3 py-1 text-xs font-semibold" style="background:rgba(239,68,68,0.15);color:#f87171">● Unverified</span>
                @else
                    <span class="rounded-full px-3 py-1 text-xs font-semibold" style="background:rgba(255,255,255,0.08);color:rgba(244,236,215,0.4)">● No Status</span>
                @endif
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="updateKtpStatus('verified')"
                    class="rounded-lg border border-green-500/40 px-4 py-1.5 text-xs font-semibold text-green-400 hover:bg-green-500/10"
                    style="background:rgba(74,222,128,0.07)">✓ Set Verified</button>
                <button type="button" onclick="updateKtpStatus('unverified')"
                    class="rounded-lg border border-red-500/40 px-4 py-1.5 text-xs font-semibold text-red-400 hover:bg-red-500/10"
                    style="background:rgba(239,68,68,0.07)">✗ Set Unverified</button>
            </div>
            <p id="edit-ktp-status-msg" class="mt-2 text-xs text-cream/40 min-h-[1.2em]"></p>
        </div>
    </div>
    @endif

    <script>
    function updateKtpStatus(status) {
        fetch('/admin/users/{{ $user->id }}/ktp-status', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: status })
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.success) {
                const badge = document.getElementById('edit-ktp-status-badge');
                const msg   = document.getElementById('edit-ktp-status-msg');
                if (status === 'verified') {
                    badge.innerHTML = '<span class="rounded-full px-3 py-1 text-xs font-semibold" style="background:rgba(74,222,128,0.15);color:#4ade80">● Verified</span>';
                } else if (status === 'unverified') {
                    badge.innerHTML = '<span class="rounded-full px-3 py-1 text-xs font-semibold" style="background:rgba(239,68,68,0.15);color:#f87171">● Unverified</span>';
                }
                msg.textContent = 'Status diperbarui ke: ' + status;
            }
        })
        .catch(function () {
            document.getElementById('edit-ktp-status-msg').textContent = 'Gagal memperbarui status.';
        });
    }
    </script>

    <div class="mt-4 text-xs text-cream/40">
        User ID: {{ $user->id }} &middot; Bergabung: {{ $user->created_at->format('d M Y, H:i') }}
    </div>

    @if(in_array(auth()->user()->email, ['admin@admin.com', 'audreychantal308@gmail.com', 'rezaalsabili2241@gmail.com', 'adelaoktavina01@gmail.com', 'amandasalsabillah08@gmail.com']))
    <div class="mt-6 rounded-2xl border border-red-500/20 p-5" style="background:rgba(239,68,68,0.05)">
        <p class="text-xs uppercase tracking-widest text-red-400/60 mb-3">Danger Zone</p>
        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ addslashes($user->name) }} ({{ addslashes($user->email) }})? Tindakan ini tidak dapat dibatalkan.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-lg border border-red-500/40 px-4 py-2 text-sm font-semibold text-red-400 hover:bg-red-500/10">Hapus Akun Ini</button>
        </form>
    </div>
    @endif
</div>
@endsection
