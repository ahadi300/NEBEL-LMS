<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('lesson_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('instructor_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('title');
            $table->longText('description')->nullable();

            $table->string('room_name')->unique();

            $table->timestamp('scheduled_start_at');
            $table->timestamp('scheduled_end_at');

            $table->timestamp('actual_start_at')->nullable();
            $table->timestamp('actual_end_at')->nullable();

            $table->enum('status', [
                'scheduled',
                'live',
                'completed',
                'cancelled'
            ])->default('scheduled');

            $table->boolean('recording_enabled')->default(true);

            $table->timestamps();

            $table->index(['course_id', 'status']);
            $table->index(['instructor_id', 'scheduled_start_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_sessions');
    }
};
