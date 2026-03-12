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
        Schema::table('assessment_categories', function (Blueprint $table) {
            $table->text('description')->nullable()->after('nama_kategori');
            $table->string('type')->default('General')->after('description'); // e.g., 'Siswa', 'Karyawan'
            $table->boolean('is_active')->default(true)->after('bobot');
        });

        Schema::table('assessments', function (Blueprint $table) {
            $table->string('period')->nullable()->after('tanggal'); // e.g., 'Minggu 1 Jan 2026'
            $table->text('general_notes')->nullable()->after('period'); // Catatan/Feedback
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assessment_categories', function (Blueprint $table) {
            $table->dropColumn(['description', 'type', 'is_active']);
        });

        Schema::table('assessments', function (Blueprint $table) {
            $table->dropColumn(['period', 'general_notes']);
        });
    }
};
