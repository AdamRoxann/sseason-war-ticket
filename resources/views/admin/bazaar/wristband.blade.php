@extends('layouts.app')
@section('content')
<div class="py-10 max-w-xl">
    <a href="{{ route('admin.dashboard') }}" class="text-sm text-gold">← Admin dashboard</a>
    <h1 class="mt-3 font-display text-5xl">Wristband Linking</h1>
    <p class="mt-2 text-sm text-cream/50">Scan ticket QR → scan wristband QR → link them.</p>

    <div class="mt-8 rounded-2xl border border-gold/20 p-6 space-y-5" style="background:rgba(0,0,0,0.55)">
        <div>
            <label class="mb-1 block text-xs text-cream/60">Ticket QR code</label>
            <input id="wb-ticket" type="text" class="form-input w-full font-mono" placeholder="Scan or type ticket code">
        </div>
        <div>
            <label class="mb-1 block text-xs text-cream/60">Wristband QR code</label>
            <input id="wb-wristband" type="text" class="form-input w-full font-mono" placeholder="Scan wristband QR">
        </div>
        <button type="button" onclick="linkWristband()" class="rounded-full bg-gold px-7 py-3 font-semibold text-olive">Link Wristband</button>
        <p id="wb-msg" class="text-sm font-semibold min-h-5"></p>
    </div>

    <div id="wb-result" class="hidden mt-6 rounded-2xl border border-green-500/30 p-6 space-y-2" style="background:rgba(0,0,0,0.55)">
        <p class="text-xs uppercase tracking-widest text-green-400">Linked</p>
        <p id="wb-result-name" class="font-semibold text-cream"></p>
        <p id="wb-result-email" class="text-sm text-cream/50"></p>
        <p id="wb-result-wristband" class="text-xs font-mono text-gold/70"></p>
        <button type="button" onclick="resetWb()" class="mt-2 rounded-full border border-cream/20 px-5 py-2 text-sm text-cream/60">Next</button>
    </div>
</div>
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

document.getElementById('wb-ticket').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); document.getElementById('wb-wristband').focus(); }
});
document.getElementById('wb-wristband').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); linkWristband(); }
});

function linkWristband() {
    const ticket = document.getElementById('wb-ticket').value.trim();
    const wristband = document.getElementById('wb-wristband').value.trim();
    const msg = document.getElementById('wb-msg');
    if (!ticket || !wristband) { msg.style.color='#f87171'; msg.textContent='Isi kedua field.'; return; }
    msg.style.color='#d7bd72'; msg.textContent='Menghubungkan…';
    fetch('{{ route('admin.bazaar.wristband.link') }}', {
        method:'POST',
        headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},
        body:JSON.stringify({ticket_code:ticket, wristband_qr:wristband})
    }).then(r => r.json()).then(d => {
        if (d.success) {
            msg.textContent='';
            document.getElementById('wb-result-name').textContent = d.ticket.user;
            document.getElementById('wb-result-email').textContent = d.ticket.email;
            document.getElementById('wb-result-wristband').textContent = 'Wristband: ' + d.wristband_qr;
            document.getElementById('wb-result').classList.remove('hidden');
        } else { msg.style.color='#f87171'; msg.textContent='⚠ ' + d.message; }
    }).catch(() => { msg.style.color='#f87171'; msg.textContent='Error.'; });
}

function resetWb() {
    document.getElementById('wb-ticket').value='';
    document.getElementById('wb-wristband').value='';
    document.getElementById('wb-msg').textContent='';
    document.getElementById('wb-result').classList.add('hidden');
    document.getElementById('wb-ticket').focus();
}
</script>
@endsection
