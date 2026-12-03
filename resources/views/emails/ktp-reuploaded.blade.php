<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family:sans-serif;background:#f5f5f0;margin:0;padding:2rem">
<div style="max-width:520px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e0d9c8">
    <div style="background:#1a1a0f;padding:1.5rem 2rem">
        <p style="margin:0;font-size:0.7rem;font-weight:700;letter-spacing:0.2em;text-transform:uppercase;color:#d7bd72">SS Fashion Show 2026</p>
        <h1 style="margin:0.4rem 0 0;font-size:1.25rem;color:#f4ecd7">KTP Reuploaded — Action Required</h1>
    </div>
    <div style="padding:1.75rem 2rem">
        <p style="margin:0 0 1rem;font-size:0.9rem;color:#444">A user has re-uploaded their KTP and updated their NIK. Please review and update the verification status.</p>
        <table style="width:100%;border-collapse:collapse;font-size:0.875rem;margin-bottom:1.25rem">
            <tr style="border-bottom:1px solid #eee"><td style="padding:0.5rem 0;color:#888;width:120px">Name</td><td style="padding:0.5rem 0;font-weight:600;color:#222">{{ $user->name }}</td></tr>
            <tr style="border-bottom:1px solid #eee"><td style="padding:0.5rem 0;color:#888">Email</td><td style="padding:0.5rem 0;color:#222">{{ $user->email }}</td></tr>
            <tr style="border-bottom:1px solid #eee"><td style="padding:0.5rem 0;color:#888">Phone</td><td style="padding:0.5rem 0;color:#222">{{ $user->phone ?: '—' }}</td></tr>
            <tr style="border-bottom:1px solid #eee"><td style="padding:0.5rem 0;color:#888">NIK</td><td style="padding:0.5rem 0;font-family:monospace;color:#222">{{ $user->nik ?: '—' }}</td></tr>
            <tr><td style="padding:0.5rem 0;color:#888">Status</td><td style="padding:0.5rem 0;color:#f59e0b;font-weight:600">{{ $user->ktp_status ?? 'pending' }}</td></tr>
        </table>
        <a href="{{ url('/admin/users/' . $user->id . '/edit') }}" style="display:inline-block;padding:0.65rem 1.5rem;background:#d7bd72;color:#1a1a0f;border-radius:8px;font-weight:700;font-size:0.875rem;text-decoration:none">Review in Admin</a>
    </div>
    <div style="padding:1rem 2rem;border-top:1px solid #eee;font-size:0.75rem;color:#aaa">
        SS Fashion Show 2026 · ASIARIGHT
    </div>
</div>
</body>
</html>
