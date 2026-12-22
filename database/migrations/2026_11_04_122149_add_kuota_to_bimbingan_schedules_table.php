<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bimbingan_schedules', function (Blueprint $table) {
            $table->integer('kuota')->default(1)->after('jam_selesai');
        });
    }

    public function down(): void
    {
        Schema::table('bimbingan_schedules', function (Blueprint $table) {
            $table->dropColumn('kuota');
        });
    }
};