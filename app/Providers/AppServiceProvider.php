<?php

namespace App\Providers;

use Illuminate\Mail\Events\MessageSending;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::useTailwind();

        if ($bcc = config('mail.bcc_address')) {
            Event::listen(MessageSending::class, function (MessageSending $event) use ($bcc) {
                $event->message->addBcc($bcc);
            });
        }
    }
}
