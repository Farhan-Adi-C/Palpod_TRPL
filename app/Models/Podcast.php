<?php

namespace App\Models;

use App\Enums\CommentStatus;
use App\Enums\ContentStatus;
use Database\Factories\PodcastFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Podcast extends Model
{
    /** @use HasFactory<PodcastFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'youtube_id',
        'slug',
        'episode_number',
        'title',
        'subtitle',
        'description',
        'published_at',
        'duration_seconds',
        'thumbnail_url',
        'is_featured',
        'status',
        'view_count',
        'like_count',
        'comment_count',
        'estimated_minutes_watched',
        'average_view_duration_seconds',
        'metrics_synced_at',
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
            'is_featured' => 'boolean',
            'status' => ContentStatus::class,
            'view_count' => 'integer',
            'like_count' => 'integer',
            'comment_count' => 'integer',
            'estimated_minutes_watched' => 'integer',
            'average_view_duration_seconds' => 'integer',
            'metrics_synced_at' => 'datetime',
        ];
    }

    /**
     * Get the admin user who created this podcast entry.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get linked Spotify audio podcast versions of this episode.
     */
    public function audioPodcasts(): HasMany
    {
        return $this->hasMany(AudioPodcast::class, 'podcast_id');
    }

    /**
     * Get all guest comments on this video podcast.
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
     * Scope query to only published episodes ready for public viewing.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', ContentStatus::Published);
    }

    /**
     * Scope query to featured episodes.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Resolve the display thumbnail URL (custom override or YouTube maxresdefault).
     */
    public function resolvedThumbnailUrl(string $size = 'maxresdefault'): string
    {
        if (! empty($this->thumbnail_url)) {
            return $this->thumbnail_url;
        }

        return "https://i.ytimg.com/vi/{$this->youtube_id}/{$size}.jpg";
    }

    /**
     * Format duration in minutes for compact badge chips (e.g., "19 mins").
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
