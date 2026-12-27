<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedTinyInteger('day_of_week'); // 1 = Senin .. 6 = Sabtu
            $table->string('start_time', 5); // Format HH:MM, contoh 08:00
            $table->string('end_time', 5);   // Format HH:MM, contoh 10:30
            $table->string('room', 100)->nullable();
            $table->string('lecturer', 120)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'day_of_week', 'start_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_schedules');
    }
};