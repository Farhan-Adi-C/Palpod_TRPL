<?php

namespace Database\Factories;

use App\Enums\CommentStatus;
use App\Models\Comment;
use App\Models\Podcast;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'commentable_type' => Podcast::class,
            'commentable_id' => Podcast::factory(),
            'author_name' => fake()->name(),
            'body' => fake()->sentence(10),
            'status' => CommentStatus::Pending,
            'ip_hash' => hash('sha256', fake()->ipv4()),
            'moderated_by' => null,
            'moderated_at' => null,
        ];
    }

    /**
     * Configure the comment as pending moderation.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => CommentStatus::Pending,
            'moderated_by' => null,
            'moderated_at' => null,
        ]);
    }

    /**
     * Configure the comment as approved.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => CommentStatus::Approved,
            'moderated_at' => now(),
        ]);
    }

    /**
     * Configure the comment as rejected.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => CommentStatus::Rejected,
            'moderated_at' => now(),
        ]);
    }
}
