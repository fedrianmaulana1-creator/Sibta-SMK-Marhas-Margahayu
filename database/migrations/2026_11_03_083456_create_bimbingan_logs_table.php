<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bimbingan_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal_bimbingan');
            $table->string('bab_bimbingan'); 
            $table->text('catatan_revisi');
            $table->enum('status_kemajuan', ['Perlu Revisi', 'ACC Bab', 'Selesai TA'])->default('Perlu Revisi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bimbingan_logs');
    }
};