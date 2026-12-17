<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\AudioPodcast;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<AudioPodcast>
 */
class AudioPodcastFactory extends Factory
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
            'spotify_episode_id' => Str::random(22),
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(4)),
            'episode_number' => fake()->numberBetween(1, 200),
            'title' => $title,
            'description' => fake()->paragraph(3),
            'published_at' => now()->subDays(fake()->numberBetween(1, 60)),
            'duration_seconds' => fake()->numberBetween(900, 3600),
            'cover_image_path' => null,
            'podcast_id' => null,
            'status' => ContentStatus::Published,
            'created_by' => User::factory(),
        ];
    }

    /**
     * Configure the audio podcast as published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ContentStatus::Published,
            'published_at' => $attributes['published_at'] ?? now()->subDay(),
        ]);
    }

    /**
     * Configure the audio podcast as a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ContentStatus::Draft,
        ]);
    }
}
