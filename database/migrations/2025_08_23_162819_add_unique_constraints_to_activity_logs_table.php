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
        Schema::table('activity_logs', function (Blueprint $table) {
            // Add unique constraint to prevent exact duplicate entries
            // This will prevent duplicates based on user, action, description, IP, and timestamp
            $table->unique(
                ['user_id', 'action', 'description', 'ip_address', 'created_at'],
                'unique_activity_log'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropUnique('unique_activity_log');
        });
    }
};
