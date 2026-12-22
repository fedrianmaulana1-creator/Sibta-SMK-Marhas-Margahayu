<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');

            Schema::create('bimbingan_bookings_temp', function (Blueprint $table) {
                $table->id();
                $table->foreignId('schedule_id')->constrained('bimbingan_schedules')->onDelete('cascade');
                $table->foreignId('siswa_id')->constrained('users')->onDelete('cascade');
                $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'dibatalkan', 'selesai'])->default('menunggu');
                $table->text('catatan_siswa')->nullable();
                $table->text('catatan_guru')->nullable();
                $table->timestamps();
            });

            DB::statement('INSERT INTO bimbingan_bookings_temp SELECT id, schedule_id, siswa_id, status, catatan_siswa, catatan_guru, created_at, updated_at FROM bimbingan_bookings;');
            Schema::drop('bimbingan_bookings');
            Schema::rename('bimbingan_bookings_temp', 'bimbingan_bookings');

            DB::statement('PRAGMA foreign_keys = ON;');
        } else {
            DB::statement("ALTER TABLE bimbingan_bookings MODIFY COLUMN status ENUM('menunggu', 'disetujui', 'ditolak', 'dibatalkan', 'selesai') NOT NULL DEFAULT 'menunggu'");
        }

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'kelas')) {
                $table->string('kelas', 50)->nullable()->after('nis_nip');
            }
            if (!Schema::hasColumn('users', 'jenis_kelamin')) {
                $table->string('jenis_kelamin', 20)->nullable()->after('kelas');
            }
        });
    }

    public function down(): void
    {
        //
    }
};