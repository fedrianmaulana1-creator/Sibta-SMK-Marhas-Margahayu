<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->unsignedBigInteger('guru_pembimbing_id')->nullable()->after('role');
        $table->foreign('guru_pembimbing_id')->references('id')->on('users')->nullOnDelete();
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['guru_pembimbing_id']);
        $table->dropColumn('guru_pembimbing_id');
    });
}
};
