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
        // Modify enum to include 'terlambat'
        if (\Illuminate\Support\Facades\Schema::getConnection()->getDriverName() === 'mysql') {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE attendance_details MODIFY COLUMN status ENUM('hadir', 'izin', 'sakit', 'alpa', 'terlambat') NOT NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (\Illuminate\Support\Facades\Schema::getConnection()->getDriverName() === 'mysql') {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE attendance_details MODIFY COLUMN status ENUM('hadir', 'izin', 'sakit', 'alpa') NOT NULL");
        }
    }
};
