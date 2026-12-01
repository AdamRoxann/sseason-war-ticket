<?php

namespace App\Jobs;

use App\Mail\TicketIssued;
use App\Models\Ticket;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class GenerateTicketQr implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 30;

    public function __construct(public readonly Ticket $ticket) {}

    public function handle(): void
    {
        $result = (new Builder(
            writer: new PngWriter(),
            data: route('tickets.show', $this->ticket),
            size: 300,
            margin: 10
        ))->build();

        $path = 'ticket-qr/' . $this->ticket->public_code . '.png';
        Storage::disk('public')->put($path, $result->getString());

        $this->ticket->update(['qr_path' => $path]);

        $this->ticket->refresh()->load(['user', 'event', 'category']);
        Mail::to($this->ticket->user->email)->queue(new TicketIssued($this->ticket));
    }
}
