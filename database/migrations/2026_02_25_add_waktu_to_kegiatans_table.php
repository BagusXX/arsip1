<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kegiatans', function (Blueprint $table) {
            // Add time columns for start and end times
            if (!Schema::hasColumn('kegiatans', 'waktu_mulai')) {
                $table->time('waktu_mulai')->nullable()->after('tanggal_pelaksanaan');
            }
            if (!Schema::hasColumn('kegiatans', 'waktu_selesai')) {
                $table->time('waktu_selesai')->nullable()->after('waktu_mulai');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kegiatans', function (Blueprint $table) {
            if (Schema::hasColumn('kegiatans', 'waktu_mulai')) {
                $table->dropColumn('waktu_mulai');
            }
            if (Schema::hasColumn('kegiatans', 'waktu_selesai')) {
                $table->dropColumn('waktu_selesai');
            }
        });
    }
};
