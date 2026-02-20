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
        Schema::table('attendances', function (Blueprint $table) {
            $table->enum('status', ['draft', 'active', 'closed', 'locked'])
                  ->default('draft')
                  ->after('qr_expires_at');
            $table->timestamp('closed_at')->nullable()->after('end_time');
            $table->unsignedBigInteger('locked_by')->nullable()->after('closed_at');
            
            $table->foreign('locked_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign(['locked_by']);
            $table->dropColumn(['status', 'closed_at', 'locked_by']);
        });
    }
};
