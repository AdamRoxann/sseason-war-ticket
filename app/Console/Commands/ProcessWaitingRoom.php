<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Services\WaitingRoomService;
use Illuminate\Console\Command;
use Throwable;

class ProcessWaitingRoom extends Command
{
    protected $signature = 'ticketwar:process-waiting-room
                            {--once : Run one processing cycle and exit}
                            {--interval=1 : Seconds between processing cycles}';

    protected $description = 'Process waiting-room admissions independently of visitor requests';

    public function handle(WaitingRoomService $waitingRoom): int
    {
        $interval = max(1, (int) $this->option('interval'));

        do {
            try {
                Event::query()
                    ->where('is_active', true)
                    ->whereNotNull('registration_opens_at')
                    ->where('registration_opens_at', '<=', now())
                    ->each(function (Event $event) use ($waitingRoom) {
                        $waitingRoom->admitNext($event);
                    });
            } catch (Throwable $exception) {
                report($exception);
                $this->error($exception->getMessage());
            }

            if ($this->option('once')) {
                break;
            }

            sleep($interval);
        } while (true);

        return self::SUCCESS;
    }
}
