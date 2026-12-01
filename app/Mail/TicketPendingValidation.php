<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketPendingValidation extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Ticket $ticket) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pendaftaran Tiket A SSeason to Bloom Diterima – Sedang Dicek (Maks. 1x24 Jam)',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket-pending-validation',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
