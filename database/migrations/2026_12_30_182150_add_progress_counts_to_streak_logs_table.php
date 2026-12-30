<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('streak_logs', function (Blueprint $table) {
            $table->unsignedInteger('task_created_count')->default(0)->after('schedule_checked');
            $table->unsignedInteger('subtask_completed_count')->default(0)->after('task_created_count');
        });
    }

    public function down(): void
    {
        Schema::table('streak_logs', function (Blueprint $table) {
            $table->dropColumn(['task_created_count', 'subtask_completed_count']);
        });
    }
};