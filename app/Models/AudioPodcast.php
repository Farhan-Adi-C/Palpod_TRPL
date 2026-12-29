<?php

namespace App\Models;

use App\Enums\CommentStatus;
use App\Enums\ContentStatus;
use Database\Factories\AudioPodcastFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Throwable;

class AudioPodcast extends Model
{
    /** @use HasFactory<AudioPodcastFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'spotify_episode_id',
        'slug',
        'episode_number',
        'title',
        'description',
        'published_at',
        'duration_seconds',
        'cover_image_path',
        'podcast_id',
        'status',
        'created_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'episode_number' => 'integer',
            'published_at' => 'datetime',
            'duration_seconds' => 'integer',
            'status' => ContentStatus::class,
        ];
    }

    /**
     * Get the related YouTube video podcast if linked.
     */
    public function podcast(): BelongsTo
    {
        return $this->belongsTo(Podcast::class, 'podcast_id');
    }

    /**
     * Get the admin user who created this audio podcast entry.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all guest comments on this audio podcast.
     */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /**
     * Get approved guest comments ordered newest first.
     */
    public function approvedComments(): MorphMany
    {
        return $this->comments()
            ->where('status', CommentStatus::Approved)
            ->latest();
    }

    /**
     * Scope query to only published audio episodes.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', ContentStatus::Published);
    }

    /**
     * Get the public URL for the uploaded cover image, or fall back to Spotify embed artwork.
     */
    public function coverImageUrl(): ?string
    {
        if (! empty($this->cover_image_path)) {
            return Storage::disk('public')->url($this->cover_image_path);
        }

        return $this->spotifyEmbedThumbnailUrl();
    }

    /**
     * Resolve and cache the episode artwork URL from Spotify's public oEmbed endpoint.
     */
    public function spotifyEmbedThumbnailUrl(): ?string
    {
        if (empty($this->spotify_episode_id) || app()->runningUnitTests()) {
            return null;
        }

        $cacheKey = "spotify_oembed_thumb_{$this->spotify_episode_id}";
        $cached = Cache::get($cacheKey);

        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        try {
            $response = Http::timeout(3)
                ->acceptJson()
                ->get('https://open.spotify.com/oembed', [
                    'url' => "https://open.spotify.com/episode/{$this->spotify_episode_id}",
                ]);

            if (! $response->successful()) {
                return null;
            }

            $thumbnailUrl = $response->json('thumbnail_url');

            if (! is_string($thumbnailUrl) || $thumbnailUrl === '') {
                return null;
            }

            Cache::put($cacheKey, $thumbnailUrl, now()->addDays(7));

            return $thumbnailUrl;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Format duration in minutes for compact badge chips (e.g., "32 mins").
     */
    public function formattedDuration(): string
    {
        if ($this->duration_seconds <= 0) {
            return '-';
        }

        $minutes = max(1, (int) round($this->duration_seconds / 60));

        return "{$minutes} mins";
    }
}
