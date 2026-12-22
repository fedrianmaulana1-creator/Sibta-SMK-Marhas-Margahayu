<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengumumen', function (Blueprint $table) {
            if (!Schema::hasColumn('pengumumen', 'file_path')) {
                $table->string('file_path')->nullable()->after('isi');
            }
            if (!Schema::hasColumn('pengumumen', 'file_name')) {
                $table->string('file_name')->nullable()->after('file_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengumumen', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'file_name']);
        });
    }
};