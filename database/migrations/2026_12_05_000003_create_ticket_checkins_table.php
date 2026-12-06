<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ticket_checkins', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ticket_id')->index();
            $table->unsignedBigInteger('wristband_id')->nullable()->index();
            $table->enum('direction', ['in', 'out']);
            $table->unsignedBigInteger('scanned_by')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('ticket_checkins'); }
};
