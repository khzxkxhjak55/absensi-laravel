<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('qr_token')->nullable()->after('subject_id');
            $table->timestamp('qr_expires_at')->nullable()->after('qr_token');
            $table->time('start_time')->nullable()->after('qr_expires_at');
            $table->time('end_time')->nullable()->after('start_time');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['qr_token', 'qr_expires_at', 'start_time', 'end_time', 'deleted_at']);
        });
    }
};
