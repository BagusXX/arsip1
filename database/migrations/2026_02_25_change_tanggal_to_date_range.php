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
            // Tambah kolom tanggal mulai dan selesai
            if (!Schema::hasColumn('kegiatans', 'tanggal_mulai')) {
                $table->date('tanggal_mulai')->after('tanggal_pelaksanaan')->nullable();
            }
            if (!Schema::hasColumn('kegiatans', 'tanggal_selesai')) {
                $table->date('tanggal_selesai')->after('tanggal_mulai')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kegiatans', function (Blueprint $table) {
            $table->dropColumn(['tanggal_mulai', 'tanggal_selesai']);
        });
    }
};
