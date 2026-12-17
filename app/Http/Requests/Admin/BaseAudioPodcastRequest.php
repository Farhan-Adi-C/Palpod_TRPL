<?php

namespace App\Http\Requests\Admin;

use App\Enums\ContentStatus;
use App\Models\AudioPodcast;
use App\Models\Podcast;
use App\Services\SpotifyUrlParser;
use App\Services\UniqueSlugGenerator;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

abstract class BaseAudioPodcastRequest extends FormRequest
{
    /**
     * Get the ID to ignore for unique rules when updating, or null when storing.
     */
    abstract protected function ignoreAudioPodcastId(): ?int;

    /**
     * Normalize Spotify URL, slug, duration, and linked podcast ID before validation.
     */
    protected function prepareForValidation(): void
    {
        $parser = app(SpotifyUrlParser::class);
        $slugGenerator = app(UniqueSlugGenerator::class);

        $rawUrl = trim((string) $this->input('spotify_url', ''));
        $extractedId = $rawUrl !== '' ? $parser->extractEpisodeId($rawUrl) : null;

        $rawSlug = trim((string) $this->input('slug', ''));
        $title = trim((string) $this->input('title', ''));

        $resolvedSlug = $rawSlug !== ''
            ? Str::slug($rawSlug)
            : $slugGenerator->generate(AudioPodcast::class, $title, $this->ignoreAudioPodcastId());

        $durationSeconds = $this->filled('duration_seconds')
            ? max(0, (int) $this->input('duration_seconds'))
            : (max(0, (int) $this->input('duration_minutes', 0)) * 60)
                + max(0, min(59, (int) $this->input('duration_seconds_part', 0)));

        $this->merge([
            'spotify_url' => $rawUrl,
            'spotify_episode_id' => $extractedId,
            'slug' => $resolvedSlug,
            'duration_seconds' => $durationSeconds,
            'podcast_id' => $this->filled('podcast_id') ? (int) $this->input('podcast_id') : null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $ignoreId = $this->ignoreAudioPodcastId();

        return [
            'spotify_url' => ['required', 'string', 'max:500'],
            'spotify_episode_id' => [
                'nullable',
                'string',
                'max:64',
                Rule::unique(AudioPodcast::class, 'spotify_episode_id')->ignore($ignoreId),
            ],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:180',
                Rule::unique(AudioPodcast::class, 'slug')->ignore($ignoreId),
            ],
            'episode_number' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'description' => ['nullable', 'string', 'max:10000'],
            'published_at' => ['nullable', 'date'],
            'duration_minutes' => ['nullable', 'integer', 'min:0', 'max:1440'],
            'duration_seconds_part' => ['nullable', 'integer', 'min:0', 'max:59'],
            'duration_seconds' => ['required', 'integer', 'min:0', 'max:86400'],
            'podcast_id' => ['nullable', 'integer', Rule::exists(Podcast::class, 'id')],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_cover_image' => ['nullable', 'boolean'],
            'status' => ['required', Rule::enum(ContentStatus::class)],
        ];
    }

    /**
     * Validate that the provided Spotify URL yielded a valid episode ID.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->filled('spotify_url') && ! $this->filled('spotify_episode_id')) {
                    $validator->errors()->add(
                        'spotify_url',
                        'Link Spotify tidak valid. Gunakan link episode seperti https://open.spotify.com/episode/...',
                    );
                }
            },
        ];
    }

    /**
     * Custom Indonesian validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'spotify_url.required' => 'Link episode Spotify wajib diisi.',
            'spotify_episode_id.unique' => 'Episode Spotify tersebut sudah terdaftar di sistem.',
            'title.required' => 'Judul audio podcast wajib diisi.',
            'slug.unique' => 'Slug URL sudah digunakan oleh audio podcast lain.',
            'cover_image.image' => 'Cover gambar harus berupa file gambar yang valid.',
            'cover_image.max' => 'Ukuran cover gambar maksimal 2 MB.',
            'status.required' => 'Status publikasi wajib dipilih.',
        ];
    }
}
