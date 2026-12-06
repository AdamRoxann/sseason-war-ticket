<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('waiting_room_entry_id')->nullable()->change();
        });
    }
    public function down(): void {
        // intentionally left as nullable — reverting would break bazaar tickets
    }
};
