<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\Podcast;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Podcast>
 */
class PodcastFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'youtube_id' => Str::random(11),
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(4)),
            'episode_number' => fake()->numberBetween(1, 200),
            'title' => $title,
            'subtitle' => fake()->sentence(6),
            'description' => fake()->paragraphs(2, true),
            'published_at' => now()->subDays(fake()->numberBetween(1, 60)),
            'duration_seconds' => fake()->numberBetween(600, 3600),
            'thumbnail_url' => null,
            'is_featured' => false,
            'status' => ContentStatus::Published,
            'view_count' => fake()->numberBetween(0, 5000),
            'like_count' => fake()->numberBetween(0, 500),
            'comment_count' => 0,
            'estimated_minutes_watched' => 0,
            'average_view_duration_seconds' => 0,
            'metrics_synced_at' => null,
            'created_by' => User::factory(),
        ];
    }

    /**
     * Configure the podcast as published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ContentStatus::Published,
            'published_at' => $attributes['published_at'] ?? now()->subDay(),
        ]);
    }

    /**
     * Configure the podcast as a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ContentStatus::Draft,
        ]);
    }

    /**
     * Configure the podcast as featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_featured' => true,
            'status' => ContentStatus::Published,
        ]);
    }
}
