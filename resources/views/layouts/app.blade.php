<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'A SSeason to Bloom' }} · Sheila Saukia</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>.site-logo{width:25%}@media(min-width:640px){.site-logo{width:15%}}</style>
</head>
<body class="min-h-screen bg-olive text-cream antialiased">
<header class="mx-auto flex max-w-7xl items-center justify-between px-6 py-6">
    <a href="{{ route('home') }}"><img src="{{ asset('images/ss-logo.png') }}?v={{ filemtime(public_path('images/ss-logo.png')) }}" alt="SS Logo" class="site-logo"></a>
    <nav class="flex items-center gap-4 text-sm">
        @auth
        @php $navTicket = \App\Models\Ticket::where('user_id', auth()->id())->latest()->first(); @endphp
        @if(!auth()->user()->is_admin && session('just_checked_out') && request()->routeIs('tickets.show'))
        <a href="{{ route('home') }}" class="hover:text-gold" style="white-space: nowrap">Kembali ke halaman utama</a>
        @endif
        @if(auth()->user()->is_admin)
            <a href="{{ route('admin.dashboard') }}" class="hover:text-gold">Admin</a>
            @if(auth()->user()->email === 'admin@admin.com')
            <a href="{{ route('admin.events') }}" class="hover:text-gold">Manage Events & Tiers</a>
            @endif
            <a href="{{ route('admin.scan') }}" class="hover:text-gold">Scan</a>
            <a href="{{ route('admin.activity-logs') }}" class="hover:text-gold">Logs</a>
            <a href="{{ route('admin.settings') }}" class="hover:text-gold">Settings</a>
        @endif
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="hover:text-gold">Keluar</button></form>
        @else @endauth
    </nav>
</header>
<main class="mx-auto max-w-7xl px-6 pb-20">@if(session('success'))<div class="mb-6 rounded-xl border border-gold/40 bg-gold/10 p-4 text-gold">{{ session('success') }}</div>@endif @if(session('info'))<div class="mb-6 rounded-xl border border-sky-400/40 bg-sky-400/10 p-4 text-sky-100">{{ session('info') }}</div>@endif @yield('content')</main>
<footer class="border-t border-cream/10 px-6 py-8 text-center text-xs text-cream/50">© {{ date('Y') }} ASIARIGHT. All Rights Reserved.</footer>
@stack('scripts')
</body></html>
