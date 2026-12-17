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
        Schema::create('audio_podcasts', function (Blueprint $table): void {
            $table->id();
            $table->string('spotify_episode_id', 64)->unique();
            $table->string('slug', 180)->unique();
            $table->unsignedInteger('episode_number')->nullable();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->string('cover_image_path', 500)->nullable();
            $table->foreignId('podcast_id')->nullable()->constrained('podcasts')->nullOnDelete();
            $table->string('status', 32)->default('draft')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audio_podcasts');
    }
};
