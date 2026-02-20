<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->index(['date', 'class_id', 'subject_id']);
        });

        Schema::table('attendance_details', function (Blueprint $table) {
            $table->index(['attendance_id', 'student_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex(['date', 'class_id', 'subject_id']);
        });

        Schema::table('attendance_details', function (Blueprint $table) {
            $table->dropIndex(['attendance_id', 'student_id', 'status']);
        });
    }
};
