<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Change status column from enum to string for cross-database compatibility (SQLite in tests).
     */
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            // For MySQL, alter the column to VARCHAR to allow any status value
            DB::statement("ALTER TABLE attendance_details MODIFY COLUMN status VARCHAR(20) NOT NULL DEFAULT 'hadir'");
        }
        // SQLite already uses text/string internally, so no change needed
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE attendance_details MODIFY COLUMN status ENUM('hadir', 'izin', 'sakit', 'alpa', 'terlambat') NOT NULL");
        }
    }
};
