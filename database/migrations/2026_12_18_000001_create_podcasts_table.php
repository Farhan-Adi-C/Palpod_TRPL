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
        Schema::create('podcasts', function (Blueprint $table): void {
            $table->id();
            $table->string('youtube_id', 20)->unique();
            $table->string('slug', 180)->unique();
            $table->unsignedInteger('episode_number')->nullable();
            $table->string('title', 255);
            $table->string('subtitle', 255)->nullable();
            $table->text('description')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->string('thumbnail_url', 500)->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->string('status', 32)->default('draft')->index();
            $table->unsignedBigInteger('view_count')->default(0)->index();
            $table->unsignedBigInteger('like_count')->default(0);
            $table->unsignedBigInteger('comment_count')->default(0);
            $table->unsignedBigInteger('estimated_minutes_watched')->default(0);
            $table->unsignedInteger('average_view_duration_seconds')->default(0);
            $table->timestamp('metrics_synced_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('podcasts');
    }
};
