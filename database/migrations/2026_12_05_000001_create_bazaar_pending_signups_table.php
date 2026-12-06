<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bazaar_pending_signups', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->string('name');
            $table->string('nik', 16)->nullable();
            $table->string('resi_path')->nullable();
            $table->string('ktp_path')->nullable();
            $table->unsignedBigInteger('ticket_category_id')->nullable();
            $table->unsignedBigInteger('ticket_id')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('bazaar_pending_signups'); }
};
