@extends('layouts.app')

@section('content')

{{-- Hero: 2-column --}}
<section style="padding:2.5rem 1.5rem 2rem;max-width:1100px;margin:0 auto">
    <div style="display:flex;flex-wrap:wrap;gap:2.5rem;align-items:center">

        {{-- Left: content + buttons (mobile: order 1 = top) --}}
        <div style="flex:1;min-width:280px;order:1">

            <p style="font-size:0.7rem;font-weight:700;letter-spacing:0.22em;text-transform:uppercase;color:#d7bd72;margin:0 0 1rem">
                Sheila Saukia · Bazaar · Fashion Show
            </p>

            @auth
            <h1 style="font-family:Georgia,'Times New Roman',serif;font-size:clamp(1.1rem,2.5vw,1.75rem);font-weight:500;line-height:1.15;letter-spacing:-.02em;margin:0 0 0.3rem">
                <span style="color:#e3cb8b">Selamat datang di</span><br>
                <span style="color:#f4ecd7">{{ $event?->name ?? 'A SSeason to Bloom' }}</span>
            </h1>
            <p style="font-family:Georgia,'Times New Roman',serif;font-size:clamp(0.85rem,1.8vw,1.1rem);font-weight:500;font-style:italic;color:#e3cb8b;margin:0 0 1.5rem;line-height:1.2">
                SS Fashion Show 2026
            </p>
            @else
            <h1 style="font-family:Georgia,'Times New Roman',serif;font-size:clamp(1.7rem,4.5vw,3rem);font-weight:500;line-height:1.1;letter-spacing:-.03em;margin:0 0 0.4rem">
                <span style="color:#e3cb8b">Selamat datang di</span><br>
                <span style="color:#f4ecd7">{{ $event?->name ?? 'A SSeason to Bloom' }}</span>
            </h1>
            <p style="font-family:Georgia,'Times New Roman',serif;font-size:clamp(1rem,2.8vw,1.75rem);font-weight:500;font-style:italic;color:#e3cb8b;margin:0 0 1.75rem;line-height:1.2">
                SS Fashion Show 2026
            </p>
            @endauth

            {{-- Auth notice: above buttons --}}
            @auth
                @if(!$normalSoldOut)
                <div style="background:rgba(215,189,114,0.08);border:1px solid rgba(215,189,114,0.3);border-radius:1rem;padding:1.25rem 1.5rem;margin-bottom:1.25rem">
                    <p style="margin:0 0 0.2rem;font-size:clamp(1rem,1.6vw,1.2rem);font-weight:600;line-height:1.7;color:#f4ecd7">
                        Anda belum menukarkan struk pembelanjaan Anda.
                    </p>
                    <p style="margin:0 0 1rem;font-size:0.82rem;color:rgba(244,236,215,0.5)">
                        (Struk pembelanjaan TikTok dari tanggal 23 November 2026)
                    </p>
                    <p style="margin:0;font-size:0.88rem;font-weight:700;letter-spacing:0.07em;text-transform:uppercase;color:#d7bd72">
                        Klik tombol ikuti ticket war dibawah ini  untuk mendapatkan tiket SS Fashion Show 2026
                    </p>
                </div>
                @endif
            @endauth

            {{-- Action buttons --}}
            <div style="display:flex;flex-wrap:wrap;gap:0.75rem;margin-bottom:1.75rem">
                @guest
                    @if(config('ticketwar.show_entry_buttons'))
                    <a href="{{ route('register') }}" class="landing-button landing-button--primary" style="font-size:1rem;padding:0.85rem 2.25rem">Buat Akun</a>
                    <a href="{{ route('login') }}" class="landing-button landing-button--secondary" style="font-size:1rem;padding:0.85rem 2.25rem">Masuk</a>
                    @endif
                @endguest
                @auth
                    @if($normalSoldOut)
                        @if($userTicket)
                            <a href="{{ route('tickets.show', $userTicket) }}" class="landing-button landing-button--primary">Tiket Saya</a>
                        @endif
                    @else
                        <a href="{{ route('ticket-war') }}" class="landing-button landing-button--primary">Ikut Ticket War</a>
                        @if($hasBazaarTier)
                            <form method="POST" action="{{ route('waiting-room.enter-manual') }}" style="display:contents">
                                @csrf
                                <button type="submit" class="landing-button landing-button--secondary">Registrasi Online Manual</button>
                            </form>
                        @endif
                        @if($userTicket)
                            <a href="{{ route('tickets.show', $userTicket) }}" class="landing-button landing-button--secondary">Tiket Saya</a>
                        @endif
                    @endif
                @endauth
            </div>

            {{-- Schedule --}}
            @if($event?->venue)
            <p style="margin:0 0 0.3rem;font-size:0.78rem;font-weight:600;color:rgba(215,189,114,0.75)">{{ $event->venue }}</p>
            @endif
            <div style="font-size:0.82rem;line-height:1.9;color:rgba(244,236,215,0.45)">
                <span style="font-weight:600;color:rgba(244,236,215,0.65)">Bazaar SS Fashion</span><br>
                Senin &amp; Selasa, 7–8 Desember 2026 · 10:00–22:00 WIB<br>
                <span style="font-weight:600;color:rgba(244,236,215,0.65)">A SSeason to Bloom</span><br>
                Selasa, 8 Desember 2026 · 14:00 WIB
            </div>

        </div>

        {{-- Right: banner (mobile: order 2 = bottom) --}}
        <div style="flex:1;min-width:280px;order:2">
            <img
                src="{{ asset('images/final-main-banner-org.jpg') }}"
                alt="A SSeason to Bloom by Sheila Saukia — fashion show campaign"
                fetchpriority="high"
                style="width:100%;height:auto;border-radius:1.25rem;display:block"
            >
        </div>

    </div>
</section>

{{-- Auth-only contextual banners --}}
@auth
    @if($normalSoldOut)
    <div style="padding:0 1.5rem 2rem;max-width:1100px;margin:0 auto">

        <div style="text-align:center;margin-bottom:1.25rem">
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
    @endif
@endauth

@include('partials.ktp-reupload-modal')

@endsection
