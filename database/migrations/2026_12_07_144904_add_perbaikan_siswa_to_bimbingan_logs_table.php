<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bimbingan_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('bimbingan_logs', 'is_diperbaiki_siswa')) {
                $table->boolean('is_diperbaiki_siswa')->default(false)->after('status_kemajuan');
                $table->text('catatan_perbaikan_siswa')->nullable()->after('is_diperbaiki_siswa');$table->timestamp('waktu_perbaikan_siswa')->nullable()->after('catatan_perbaikan_siswa');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bimbingan_logs', function (Blueprint $table) {$table->dropColumn(['is_diperbaiki_siswa', 'catatan_perbaikan_siswa', 'waktu_perbaikan_siswa']);
        });
    }
};