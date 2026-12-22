<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bimbingan_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bimbingan_bookings', 'hidden_by_guru')) {
                $table->boolean('hidden_by_guru')->default(false)->after('catatan_guru');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bimbingan_bookings', function (Blueprint $table) {
            $table->dropColumn('hidden_by_guru');
        });
    }
};