@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-lg py-20 text-center">
    <div class="rounded-3xl border border-cream/15 bg-black/20 px-8 py-12">
        <p class="text-5xl">⏰</p>
        <h1 class="mt-5 font-display text-4xl">Your session expired</h1>
        <p class="mt-4 text-sm leading-6 text-cream/65">
            Your checkout window has timed out. This happens when the allotted time to complete your ticket selection runs out.
        </p>
        <p class="mt-2 text-sm leading-6 text-cream/65">
            Don't worry — you can join the ticket war again and try once more.
        </p>
        <a href="{{ route('ticket-war') }}" class="mt-8 inline-block rounded-full bg-gold px-8 py-3 font-semibold text-olive transition hover:bg-[#ead59b]">
            Back to Ticket War
        </a>
    </div>
</div>
@endsection
