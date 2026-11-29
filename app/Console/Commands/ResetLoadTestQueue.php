<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use App\Models\User;
use App\Models\WaitingRoomEntry;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class ResetLoadTestQueue extends Command
{
    protected $signature   = 'loadtest:reset-queue {--event=1 : Event ID to reset}';
    protected $description = 'Clear queue, tickets, and sold counts for load test users before a test run';

    public function handle(): int
    {
        $eventId = (int) $this->option('event');

        $userIds = User::where('email', 'like', 'loadtest%@staging.test')->pluck('id');

        if ($userIds->isEmpty()) {
            $this->error('No load test users found. Run: php artisan db:seed --class=LoadTestSeeder');
            return self::FAILURE;
        }

        $this->info("Resetting load test data for event #{$eventId}...");

        $tickets = Ticket::whereIn('user_id', $userIds)->where('event_id', $eventId)->count();
        Ticket::whereIn('user_id', $userIds)->where('event_id', $eventId)->delete();
        $this->line("  Deleted {$tickets} tickets");

        $entries = WaitingRoomEntry::whereIn('user_id', $userIds)->where('event_id', $eventId)->count();
        WaitingRoomEntry::whereIn('user_id', $userIds)->where('event_id', $eventId)->delete();
        $this->line("  Deleted {$entries} queue entries");

        DB::table('ticket_categories')->where('event_id', $eventId)->update(['sold' => 0]);
        $this->line('  Reset sold counts to 0');

        $prefix = config('database.redis.options.prefix', '');
        Redis::del($prefix . "ticket-war:event:{$eventId}:queue");
        $this->line("  Cleared Redis queue key");

        $this->info('Ready for load test.');
        return self::SUCCESS;
    }
}
