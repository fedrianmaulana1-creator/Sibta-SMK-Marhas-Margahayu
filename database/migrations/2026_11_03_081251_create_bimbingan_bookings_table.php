<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('bimbingan_bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('schedule_id')->constrained('bimbingan_schedules')->cascadeOnDelete();
        $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
        $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
        $table->text('catatan_siswa')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('bimbingan_bookings');
    }
};
