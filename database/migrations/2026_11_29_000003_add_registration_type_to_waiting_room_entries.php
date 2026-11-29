<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('waiting_room_entries', function (Blueprint $table) {
            $table->string('registration_type')->default('normal')->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('waiting_room_entries', function (Blueprint $table) {
            $table->dropColumn('registration_type');
        });
    }
};
