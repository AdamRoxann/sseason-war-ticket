<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WaitingRoomEntry;
use App\Models\Ticket;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Carbon;

class LoadTestSeeder extends Seeder
{
    // Pre-computed bcrypt hash for 'password' at cost=4 (fast for bulk seeding)
    private const HASH = '$2y$04$4YVwm9ozG.OoVVf/A0fwWe31SmlSD3ZVwyH78FTSP46aBnY7cPuBW';

    private const TOTAL = 10000;
    private const CHUNK  = 500;

    public function run(): void
    {
        $this->command->info('Resetting previous load test data...');
        $this->resetTestData();

        $this->command->info('Seeding 10,000 test users...');
        $this->seedUsers();

        $this->command->info('Done. Run: php artisan loadtest:reset-queue before each test run.');
    }

    private function resetTestData(): void
    {
        // Clear tickets and queue entries for test users
        $userIds = User::where('email', 'like', 'loadtest%@staging.test')->pluck('id');

        if ($userIds->isNotEmpty()) {
            Ticket::whereIn('user_id', $userIds)->delete();
            WaitingRoomEntry::whereIn('user_id', $userIds)->delete();
        }

        // Reset sold counts for all categories on the load test event
        DB::table('ticket_categories')
            ->where('event_id', 1)
            ->update(['sold' => 0]);

        // Clear the Redis waiting queue for event 1
        $prefix = config('database.redis.options.prefix', '');
        Redis::del($prefix . 'ticket-war:event:1:queue');

        $this->command->info('Previous test data cleared.');
    }

    private function seedUsers(): void
    {
        // Collect existing emails into a plain PHP array for fast lookup
        $existing = User::where('email', 'like', 'loadtest%@staging.test')
            ->pluck('email')
            ->flip()
            ->all();

        $now  = Carbon::now()->toDateTimeString();
        $rows = [];
        $new  = 0;

        for ($i = 1; $i <= self::TOTAL; $i++) {
            $email = 'loadtest' . str_pad($i, 3, '0', STR_PAD_LEFT) . '@staging.test';

            if (isset($existing[$email])) {
                continue;
            }

            $rows[] = [
                'name'              => 'Load Test User ' . $i,
                'email'             => $email,
                'password'          => self::HASH,
                'email_verified_at' => $now,
                'created_at'        => $now,
                'updated_at'        => $now,
            ];
            $new++;

            if (count($rows) >= self::CHUNK) {
                DB::table('users')->insert($rows);
                $rows = [];
                $this->command->getOutput()->write('.');
            }
        }

        if (!empty($rows)) {
            DB::table('users')->insert($rows);
        }

        $this->command->info("\nCreated {$new} new test users (total target: " . self::TOTAL . ").");
    }
}
