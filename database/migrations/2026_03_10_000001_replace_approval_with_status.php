<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add status column
            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status')->default('pending')->after('is_main_admin');
            }
        });

        // Migrate data from is_approved and is_rejected to status
        DB::statement("
            UPDATE users 
            SET status = CASE 
                WHEN is_rejected = true THEN 'rejected'
                WHEN is_approved = true THEN 'approved'
                ELSE 'pending'
            END
        ");

        Schema::table('users', function (Blueprint $table) {
            // Drop old columns
            if (Schema::hasColumn('users', 'is_approved')) {
                $table->dropColumn('is_approved');
            }
            if (Schema::hasColumn('users', 'is_rejected')) {
                $table->dropColumn('is_rejected');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Re-add old columns
            if (!Schema::hasColumn('users', 'is_approved')) {
                $table->boolean('is_approved')->default(false)->after('daerah_id');
            }
            if (!Schema::hasColumn('users', 'is_rejected')) {
                $table->boolean('is_rejected')->default(false)->after('is_approved');
            }
        });

        // Migrate data back
        DB::statement("
            UPDATE users 
            SET is_approved = CASE WHEN status = 'approved' THEN true ELSE false END,
                is_rejected = CASE WHEN status = 'rejected' THEN true ELSE false END
        ");

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
