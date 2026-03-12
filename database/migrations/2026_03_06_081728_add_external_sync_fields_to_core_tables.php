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
        Schema::table('classes', function (Blueprint $table) {
            $table->string('external_id')->nullable()->after('id')->index();
            $table->string('major')->nullable()->after('name');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('email')->nullable()->change();
        });

        Schema::table('students', function (Blueprint $table) {
            $table->string('external_id')->nullable()->after('id')->index();
            $table->string('nisn')->nullable()->after('nis')->index();
        });

        Schema::table('teachers', function (Blueprint $table) {
            $table->string('external_id')->nullable()->after('id')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn('external_id');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['external_id', 'nisn']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
            $table->dropColumn('username');
        });

        Schema::table('classes', function (Blueprint $table) {
            $table->dropColumn(['external_id', 'major']);
        });
    }
};
