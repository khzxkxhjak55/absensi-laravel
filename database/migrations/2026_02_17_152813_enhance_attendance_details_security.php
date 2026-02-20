<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendance_details', function (Blueprint $table) {
            $table->string('ip_address')->nullable()->after('status');
            $table->text('user_agent')->nullable()->after('ip_address');
            $table->string('device_id')->nullable()->after('user_agent');
            $table->decimal('latitude', 10, 8)->nullable()->after('device_id');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
        });
    }

    public function down(): void
    {
        Schema::table('attendance_details', function (Blueprint $table) {
            $table->dropColumn(['ip_address', 'user_agent', 'device_id', 'latitude', 'longitude']);
        });
    }
};
