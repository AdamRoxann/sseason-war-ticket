<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('registration_type')->default('normal')->after('status');
            $table->unsignedBigInteger('bazaar_code_id')->nullable()->after('registration_type');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['registration_type', 'bazaar_code_id']);
        });
    }
};
