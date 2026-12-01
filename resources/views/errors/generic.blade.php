@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-lg py-20 text-center">
    <div class="rounded-3xl border border-cream/15 bg-black/20 px-8 py-12">
        <p class="font-mono text-6xl font-bold text-gold opacity-60">{{ $status }}</p>
        <h1 class="mt-4 font-display text-4xl">{{ $title }}</h1>
        <p class="mt-4 text-sm leading-6 text-cream/65">{{ $description }}</p>
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="mt-8 inline-block rounded-full border border-cream/20 px-6 py-2.5 text-sm transition hover:border-gold hover:text-gold">
            Kembali
        </a>
        <a href="{{ route('home') }}" class="ml-3 mt-8 inline-block rounded-full bg-gold px-6 py-2.5 text-sm font-semibold text-olive transition hover:bg-[#ead59b]">
            Beranda
        </a>
    </div>
</div>
@endsection
