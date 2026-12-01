@extends('layouts.app')

@section('content')

@auth
@if(!$normalSoldOut)
{{-- Slots still available: welcome banner + war button --}}
<div class="landing-intro" style="padding-bottom:2rem">

    <h2 style="margin:0;font-family:Georgia,'Times New Roman',serif;font-size:clamp(1.6rem,5vw,3.5rem);font-weight:500;line-height:1.15;letter-spacing:-.03em">
        <span style="color:#e3cb8b">Selamat datang di</span><br>
        <span style="color:#f4ecd7">SS Fashion Show 2026</span>
    </h2>
    <p style="margin:0.3rem 0 0;color:#e3cb8b;font-family:Georgia,'Times New Roman',serif;font-size:clamp(1rem,3.5vw,2.2rem);font-weight:500;font-style:italic;line-height:1.2;letter-spacing:-.02em">
        A SSeason to Bloom
    </p>

    <div style="margin:1.5rem auto;max-width:320px;height:1px;background:linear-gradient(to right,transparent,rgba(215,189,114,0.3),transparent)"></div>

    <p style="margin:0 0 0.4rem;font-size:clamp(0.9rem,1.3vw,1rem);line-height:1.8;color:rgba(244,236,215,0.84)">
        Anda belum menukarkan struk pembelanjaan Anda.
    </p>
    <p style="margin:0 0 1.75rem;font-size:0.78rem;color:rgba(244,236,215,0.4)">
        (Struk pembelanjaan TikTok dari tanggal 23 November)
    </p>

    <p style="margin:0 0 1.1rem;font-size:0.82rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:rgba(244,236,215,0.5)">
        Klik di sini untuk mendapatkan tiket SS Fashion Show 2026
    </p>

    <div class="landing-actions" style="margin-top:0">
        <a href="{{ route('ticket-war') }}" class="landing-button landing-button--primary">Ikut Ticket War</a>
        @if($hasBazaarTier)
        <form method="POST" action="{{ route('waiting-room.enter-manual') }}" style="display:contents">
            @csrf
            <button type="submit" class="landing-button landing-button--secondary">Registrasi Online Manual</button>
        </form>
        @endif
    </div>

</div>
@else
{{-- Sold out --}}
<div style="background:rgba(0,0,0,0.55);border-bottom:1px solid rgba(215,189,114,0.2);padding:2rem 1rem">
    <div style="max-width:720px;margin:0 auto">

        <div style="text-align:center;margin-bottom:1.5rem">
            <span style="display:inline-block;background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.35);border-radius:9999px;padding:0.4rem 1.25rem;font-size:0.7rem;font-weight:700;letter-spacing:0.2em;text-transform:uppercase;color:#f87171">
                Batch 1 — Pembelian TikTok Sudah Habis (Sold Out)
            </span>
        </div>

        <div style="background:rgba(215,189,114,0.06);border:1px solid rgba(215,189,114,0.2);border-radius:1.25rem;padding:1.75rem 1.5rem">

            <p style="font-size:0.95rem;line-height:1.75;color:rgba(244,236,215,0.85);margin:0 0 1.25rem">
                Belum kebagian tiket di Batch 1? Tenang, masih ada kesempatan terakhir untuk dapat tiket konser
                <strong style="color:#f4ecd7">A SSeason to Bloom</strong> lewat
                <strong style="color:#d7bd72">Tiket Batch 2</strong> langsung di lokasi Bazaar!
            </p>

            <table style="width:100%;border-collapse:collapse;font-size:0.875rem;color:rgba(244,236,215,0.85);margin-bottom:1.25rem">
                <tr>
                    <td style="padding:0.4rem 0;vertical-align:top;white-space:nowrap;padding-right:1rem;color:rgba(215,189,114,0.75);font-weight:600;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em">Lokasi Bazaar</td>
                    <td style="padding:0.4rem 0;vertical-align:top">
                        Tennis Indoor Senayan
                        <div style="margin-top:0.35rem;display:flex;flex-wrap:wrap;gap:0.5rem">
                            <a href="https://maps.app.goo.gl/Tennis-Indoor-Senayan" target="_blank"
                               style="font-size:0.75rem;font-weight:600;color:#d7bd72;text-decoration:underline">
                                Lihat Lokasi Bazaar di Google Maps
                            </a>
                            <span style="color:rgba(244,236,215,0.3)">atau</span>
                            <a href="https://www.instagram.com/shellasaukiaofficial/" target="_blank"
                               style="font-size:0.75rem;font-weight:600;color:#d7bd72;text-decoration:underline">
                                Cek Info Terbaru di Instagram SS Fashion
                            </a>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:0.4rem 0;vertical-align:top;padding-right:1rem;color:rgba(215,189,114,0.75);font-weight:600;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em">Tanggal</td>
                    <td style="padding:0.4rem 0;vertical-align:top">Senin &amp; Selasa, 7–8 Desember 2026</td>
                </tr>
                <tr>
                    <td style="padding:0.4rem 0;vertical-align:top;padding-right:1rem;color:rgba(215,189,114,0.75);font-weight:600;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em">Syarat Belanja</td>
                    <td style="padding:0.4rem 0;vertical-align:top">
                        Belanja produk SS Fashion minimal <strong style="color:#f4ecd7">Rp5.000.000</strong>
                        <span style="color:rgba(244,236,215,0.6)"> (dalam 1 struk, tidak berlaku kelipatan) langsung di lokasi Bazaar.</span>
                    </td>
                </tr>
                <tr>
                    <td style="padding:0.4rem 0;vertical-align:top;padding-right:1rem;color:rgba(215,189,114,0.75);font-weight:600;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em">Sistem Kuota</td>
                    <td style="padding:0.4rem 0;vertical-align:top">
                        <strong style="color:#d7bd72">SIAPA CEPAT DIA DAPAT!</strong>
                        <span style="color:rgba(244,236,215,0.6)"> Tiket langsung diberikan selama persediaan masih ada.</span>
                    </td>
                </tr>
            </table>

        </div>
    </div>
</div>
@endif
@endauth

<section class="landing-carousel" data-carousel aria-label="A SSeason to Bloom campaign banners">
    <div class="landing-carousel__viewport">
        <div class="landing-carousel__track" data-carousel-track>
            <div class="landing-carousel__slide" data-carousel-slide aria-hidden="false">
                <img
                    src="{{ asset('images/final-main-banner-org.jpg') }}"
                    alt="A SSeason to Bloom by Sheila Saukia — fashion show campaign"
                    fetchpriority="high"
                >
            </div>
        </div>
    </div>
</section>

<section class="landing-intro">
    <p class="landing-eyebrow">Sheila Saukia · Fashion Show · Jakarta</p>
    <h1 class="landing-title">
        <span style="display:block;white-space:nowrap">Every Journey Has It's Season.</span>
        <span style="display:block;white-space:nowrap">Every Season Has It's Bloom.</span>
    </h1>
    <p class="landing-description">
        {{ $event?->description ?: 'Discover the event and reserve your ticket for an unforgettable experience.' }}
    </p>

    <div class="landing-actions">
        @auth
            @if($normalSoldOut)
                <a href="{{ route('tickets.index') }}" class="landing-button landing-button--secondary">Tiket Saya</a>
            @else
                <a href="{{ route('ticket-war') }}" class="landing-button landing-button--primary">Ikut Ticket War</a>
                @if($hasBazaarTier)
                    <form method="POST" action="{{ route('waiting-room.enter-manual') }}" style="display:contents">
                        @csrf
                        <button type="submit" class="landing-button landing-button--secondary">Registrasi Online Manual</button>
                    </form>
                @endif
                <a href="{{ route('tickets.index') }}" class="landing-button landing-button--secondary">Tiket Saya</a>
            @endif
        @else
            <a href="{{ route('register') }}" class="landing-button landing-button--primary">Daftar Tiket</a>
            <a href="{{ route('login') }}" class="landing-button landing-button--secondary">Masuk</a>
        @endauth
    </div>

    @if($event?->venue)<p class="landing-venue">{{ $event->venue }}</p>@endif
    <div class="landing-schedule" style="line-height:1.8">
        <span style="font-weight:600;color:rgba(244,236,215,0.8)">Bazaar SS Fashion</span><br>
        Senin &amp; Selasa, 7–8 Desember 2026<br>
        10:00–22:00 WIB<br>
        <span style="font-weight:600;color:rgba(244,236,215,0.8)">A SSeason to Bloom</span><br>
        Selasa, 8 Desember 2026<br>
        13:00 WIB
    </div>
</section>
@endsection
