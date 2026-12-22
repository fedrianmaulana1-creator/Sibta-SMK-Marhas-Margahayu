<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bimbingan_bookings', function (Blueprint $table) {
            $table->text('catatan_guru')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('bimbingan_bookings', function (Blueprint $table) {
            $table->dropColumn('catatan_guru');
        });
    }
};