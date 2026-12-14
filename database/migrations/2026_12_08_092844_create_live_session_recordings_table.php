<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_session_recordings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('live_session_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('egress_id')->nullable()->unique();

            $table->string('title');

            $table->string('file_name')->nullable();

            $table->string('file_path')->nullable();

            $table->string('mime_type')->default('video/mp4');

            $table->unsignedBigInteger('file_size')->nullable();

            $table->unsignedInteger('duration_seconds')->nullable();

            $table->enum('status', [
                'pending',
                'recording',
                'processing',
                'ready',
                'failed',
            ])->default('pending');

            $table->timestamp('started_at')->nullable();

            $table->timestamp('ended_at')->nullable();

            $table->text('error_message')->nullable();

            $table->timestamps();

            $table->index(['live_session_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_session_recordings');
    }
};