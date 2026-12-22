<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('bimbingan_schedules', function (Blueprint $table) {
        $table->id();
        $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
        $table->date('tanggal');
        $table->time('jam_mulai');
        $table->time('jam_selesai');
        $table->enum('status', ['tersedia', 'dipesan', 'selesai'])->default('tersedia');
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('bimbingan_schedules');
    }
};
