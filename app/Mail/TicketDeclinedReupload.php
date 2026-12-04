<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketDeclinedReupload extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Ticket $ticket, public ?string $adminNote = null) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bukti Resi Belum Sesuai — Harap Upload Ulang & War Kembali',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket-declined-reupload',
            with: ['adminNote' => $this->adminNote],
        );
    }

    public function attachments(): array
    {
        return [
            \Illuminate\Mail\Mailables\Attachment::fromPath(public_path('images/sample-resi-benar.png'))
                ->as('contoh-resi-benar.png')
                ->withMime('image/png'),
        ];
    }
}
