@auth
@if(auth()->user()->ktp_status === 'unverified')
{{-- KTP Reupload Modal --}}
<div id="ktp-reupload-modal" style="position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;padding:1rem;background:rgba(0,0,0,0.85);backdrop-filter:blur(6px)">
    <div style="max-width:460px;width:100%;background:#1a1a0f;border:1px solid rgba(239,68,68,0.3);border-radius:1.5rem;overflow:hidden">
        <div style="padding:1.5rem 1.75rem 1rem;border-bottom:1px solid rgba(255,255,255,0.08);display:flex;align-items:flex-start;justify-content:space-between;gap:1rem">
            <div>
                <p style="margin:0 0 0.3rem;font-size:0.65rem;font-weight:700;letter-spacing:0.22em;text-transform:uppercase;color:#f87171">Verifikasi Diperlukan</p>
                <h2 style="margin:0;font-size:1.1rem;font-weight:700;color:#f4ecd7">Foto KTP Tidak Valid</h2>
            </div>
            <button onclick="document.getElementById('ktp-reupload-modal').style.display='none'" style="display:flex;align-items:center;justify-content:center;width:2rem;height:2rem;border-radius:9999px;background:rgba(255,255,255,0.07);color:rgba(244,236,215,0.6);font-size:1.1rem;line-height:1;border:none;cursor:pointer;flex-shrink:0;margin-top:0.1rem">&times;</button>
        </div>
        <div style="padding:1.25rem 1.75rem">
            <p style="margin:0 0 1.25rem;font-size:0.875rem;color:rgba(244,236,215,0.65);line-height:1.7">
                Foto yang kamu upload bukan foto KTP yang valid. Mohon upload ulang foto <strong style="color:#f4ecd7">KTP asli</strong> kamu dan pastikan NIK sudah benar.
            </p>

            <form id="ktp-reupload-form" enctype="multipart/form-data">
                @csrf
                <div style="margin-bottom:0.75rem">
                    <label style="display:block;font-size:0.8rem;color:rgba(244,236,215,0.6);margin-bottom:0.4rem">Nama Lengkap</label>
                    <input name="name" type="text" value="{{ auth()->user()->name }}"
                        style="width:100%;padding:0.6rem 0.75rem;border-radius:0.6rem;border:1px solid rgba(255,255,255,0.15);background:rgba(255,255,255,0.05);color:#f4ecd7;font-size:0.875rem;box-sizing:border-box"
                        placeholder="Nama sesuai KTP" required>
                </div>
                <div style="margin-bottom:0.75rem">
                    <label style="display:block;font-size:0.8rem;color:rgba(244,236,215,0.6);margin-bottom:0.4rem">NIK (16 digit)</label>
                    <input name="nik" type="text" inputmode="numeric" maxlength="16" value="{{ auth()->user()->nik }}"
                        style="width:100%;padding:0.6rem 0.75rem;border-radius:0.6rem;border:1px solid rgba(255,255,255,0.15);background:rgba(255,255,255,0.05);color:#f4ecd7;font-family:monospace;font-size:0.875rem;box-sizing:border-box"
                        placeholder="0000000000000000" required>
                </div>
                <div style="margin-bottom:1rem">
                    <label style="display:block;font-size:0.8rem;color:rgba(244,236,215,0.6);margin-bottom:0.4rem">Foto KTP</label>
                    <input name="id_proof" type="file" accept="image/jpg,image/jpeg,image/png,image/webp,application/pdf"
                        style="width:100%;padding:0.6rem 0.75rem;border-radius:0.6rem;border:1px solid rgba(255,255,255,0.15);background:rgba(255,255,255,0.05);color:rgba(244,236,215,0.7);font-size:0.8rem;box-sizing:border-box"
                        required>
                    <p style="margin:0.3rem 0 0;font-size:0.7rem;color:rgba(244,236,215,0.35)">JPG, PNG, WEBP atau PDF · Maks. 25MB</p>
                </div>
                <p id="ktp-reupload-error" style="display:none;margin:0 0 0.75rem;font-size:0.8rem;color:#f87171;text-align:center"></p>
                <button type="submit" id="ktp-reupload-btn"
                    style="width:100%;padding:0.75rem;border-radius:9999px;background:#d7bd72;color:#1a1a0f;font-weight:700;font-size:0.875rem;border:none;cursor:pointer">
                    Upload KTP
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('ktp-reupload-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('ktp-reupload-btn');
    const errEl = document.getElementById('ktp-reupload-error');
    errEl.style.display = 'none';
    btn.disabled = true;
    btn.textContent = 'Mengupload…';

    const formData = new FormData(this);
    fetch('{{ route('ktp.reupload') }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: formData,
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById('ktp-reupload-modal').style.display = 'none';
            const warningModal = document.getElementById('ktp-warning-modal');
            if (warningModal) {
                warningModal.style.display = 'flex';
            }
        } else {
            throw new Error(data.message || 'Gagal upload.');
        }
    })
    .catch(err => {
        errEl.textContent = err.message || 'Terjadi kesalahan. Coba lagi.';
        errEl.style.display = 'block';
        btn.disabled = false;
        btn.textContent = 'Upload KTP';
    });
});

function showKtpReuploadModal() {
    document.getElementById('ktp-reupload-modal').style.display = 'flex';
}
</script>
@endif
@endauth
