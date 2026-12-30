<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('streak_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('activity_date');
            $table->unsignedInteger('xp_earned')->default(0);
            $table->boolean('login_checked')->default(false);
            $table->boolean('schedule_checked')->default(false);
            $table->unsignedInteger('task_completed_count')->default(0);
            $table->unsignedInteger('focus_completed_count')->default(0);
            $table->json('claimed_quests')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'activity_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('streak_logs');
    }
};