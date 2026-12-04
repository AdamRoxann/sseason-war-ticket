<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class KtpGateOpenBlast extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public User $user) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Slot tiket A SSeason to Bloom masih tersedia',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ktp-gate-open-blast',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
