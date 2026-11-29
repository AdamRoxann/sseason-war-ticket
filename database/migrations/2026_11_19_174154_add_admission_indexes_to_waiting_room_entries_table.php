
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('waiting_room_entries', function (Blueprint $table) {
            $table->index(
                ['event_id', 'status', 'expires_at'],
                'waiting_room_entries_event_status_expires_idx'
            );

            $table->index(
                ['event_id', 'status', 'id'],
                'waiting_room_entries_event_status_id_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::table('waiting_room_entries', function (Blueprint $table) {
            $table->dropIndex('waiting_room_entries_event_status_expires_idx');
            $table->dropIndex('waiting_room_entries_event_status_id_idx');
        });
    }
};
