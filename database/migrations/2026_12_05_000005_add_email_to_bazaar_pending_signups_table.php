<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('bazaar_pending_signups', function (Blueprint $table) {
            $table->string('email')->nullable()->after('nik');
        });
    }
    public function down(): void {
        Schema::table('bazaar_pending_signups', function (Blueprint $table) {
            $table->dropColumn('email');
        });
    }
};
