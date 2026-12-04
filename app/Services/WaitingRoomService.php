<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\WaitingRoomEntry;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WaitingRoomService
{
    private function key(Event $event): string
    {
        return 'ticket-war:event:'.$event->id.':queue';
    }

    public function join(Event $event, int $userId, string $registrationType = 'normal'): WaitingRoomEntry
    {
        $existingTicket = Ticket::where('event_id', $event->id)
            ->where('user_id', $userId)->first();

        if ($existingTicket && $existingTicket->status !== 'rejected') {
            throw ValidationException::withMessages([
                'queue' => 'You already have a ticket for this event. Please open My Tickets to view it.',
            ]);
        }

        $existing = WaitingRoomEntry::where('event_id', $event->id)
            ->where('user_id', $userId)->first();

        if ($existing) {
            if (in_array($existing->status, ['waiting', 'admitted'], true)) {
                return $existing;
            }

            // Any non-active entry (expired, completed with rejected/no ticket) → let them try again.
            $existing->delete();
        }

        if (!$event->registration_opens_at) {
            throw ValidationException::withMessages([
                'queue' => 'Ticket registration schedule has not been configured yet.',
            ]);
        }

        if (now()->lt($event->registration_opens_at)) {
            throw ValidationException::withMessages([
                'queue' => 'Ticket war has not opened yet.',
            ]);
        }

        if ($event->registration_closes_at && now()->gt($event->registration_closes_at)) {
            throw ValidationException::withMessages([
                'queue' => 'Ticket registration has closed.',
            ]);
        }

        try {
            $entry = WaitingRoomEntry::create([
                'event_id' => $event->id,
                'user_id' => $userId,
                'queue_token' => (string) Str::uuid(),
                'status' => 'waiting',
                'registration_type' => $registrationType,
                'joined_at' => now(),
            ]);
        } catch (UniqueConstraintViolationException) {
            // Two simultaneous requests — return whichever entry won the race.
            return WaitingRoomEntry::where('event_id', $event->id)
                ->where('user_id', $userId)
                ->firstOrFail();
        }

        Redis::zadd(
            $this->key($event),
            (float) now()->format('U.u'),
            (string) $entry->id
        );

        // Admission is handled separately by the background process.
        return $entry;
    }

    public function admitNext(Event $event): void
    {
        $lock = Cache::lock(
            'ticket-war:event:'.$event->id.':admission-lock',
            10
        );

        $lock->block(3, function () use ($event) {
            $now = now();

            // Mark expired admissions so their records reflect their actual state.
            WaitingRoomEntry::where('event_id', $event->id)
                ->where('status', 'admitted')
                ->where('expires_at', '<=', $now)
                ->update(['status' => 'expired']);

            $limit = max(1, (int) config('ticketwar.active_sessions', 100));

            $active = WaitingRoomEntry::where('event_id', $event->id)
                ->where('status', 'admitted')
                ->where('expires_at', '>', $now)
                ->count();

            $slots = max(0, $limit - $active);

            if ($slots === 0) {
                return;
            }

            $ids = Redis::zrange($this->key($event), 0, $slots - 1);

            foreach ($ids as $id) {
                $entry = WaitingRoomEntry::where('event_id', $event->id)
                    ->whereKey((int) $id)
                    ->where('status', 'waiting')
                    ->first();

                // Remove stale queue members too.
                Redis::zrem($this->key($event), $id);

                if (!$entry) {
                    continue;
                }

                $admittedAt = now();

                $entry->update([
                    'status' => 'admitted',
                    'admitted_at' => $admittedAt,
                    'expires_at' => $admittedAt->copy()->addMinutes(
                        (int) config('ticketwar.access_minutes', 5)
                    ),
                ]);
            }
        });
    }

    public function status(WaitingRoomEntry $entry): array
    {
        $entry->refresh();

        $status = $entry->status;

        // Report expiry without doing a database write on every poll.
        if ($status === 'admitted' && $entry->expires_at?->isPast()) {
            $status = 'expired';
        }

        $rank = $status === 'waiting'
            ? Redis::zrank($this->key($entry->event), (string) $entry->id)
            : null;

        return [
            'status' => $status,
            'position' => $rank === null ? null : ((int) $rank + 1),
            'expires_at' => $entry->expires_at?->toIso8601String(),
        ];
    }
}
