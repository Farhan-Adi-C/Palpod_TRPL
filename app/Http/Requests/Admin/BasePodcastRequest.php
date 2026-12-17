<?php

namespace App\Http\Requests\Admin;

use App\Enums\ContentStatus;
use App\Models\Podcast;
use App\Services\UniqueSlugGenerator;
use App\Services\YouTubeUrlParser;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

abstract class BasePodcastRequest extends FormRequest
{
    /**
     * Get the ID to ignore for unique rules when updating, or null when storing.
     */
    abstract protected function ignorePodcastId(): ?int;

    /**
     * Normalize URLs, slug, featured checkbox, and duration fields before validation.
     */
    protected function prepareForValidation(): void
    {
        $parser = app(YouTubeUrlParser::class);
        $slugGenerator = app(UniqueSlugGenerator::class);

        $rawUrl = trim((string) $this->input('youtube_url', ''));
        $extractedId = $rawUrl !== '' ? $parser->extractId($rawUrl) : null;

        $rawSlug = trim((string) $this->input('slug', ''));
        $title = trim((string) $this->input('title', ''));

        $resolvedSlug = $rawSlug !== ''
            ? Str::slug($rawSlug)
            : $slugGenerator->generate(Podcast::class, $title, $this->ignorePodcastId());

        $durationSeconds = $this->filled('duration_seconds')
            ? max(0, (int) $this->input('duration_seconds'))
            : (max(0, (int) $this->input('duration_minutes', 0)) * 60)
                + max(0, min(59, (int) $this->input('duration_seconds_part', 0)));

        $this->merge([
            'youtube_url' => $rawUrl,
            'youtube_id' => $extractedId,
            'slug' => $resolvedSlug,
            'is_featured' => $this->boolean('is_featured'),
            'duration_seconds' => $durationSeconds,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $ignoreId = $this->ignorePodcastId();

        return [
            'youtube_url' => ['required', 'string', 'max:500'],
            'youtube_id' => [
                'nullable',
                'string',
                'size:11',
                Rule::unique(Podcast::class, 'youtube_id')->ignore($ignoreId),
            ],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:180',
                Rule::unique(Podcast::class, 'slug')->ignore($ignoreId),
            ],
            'episode_number' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'published_at' => ['nullable', 'date'],
            'duration_minutes' => ['nullable', 'integer', 'min:0', 'max:1440'],
            'duration_seconds_part' => ['nullable', 'integer', 'min:0', 'max:59'],
            'duration_seconds' => ['required', 'integer', 'min:0', 'max:86400'],
            'thumbnail_url' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['required', 'boolean'],
            'status' => ['required', Rule::enum(ContentStatus::class)],
        ];
    }

    /**
     * Validate that the provided YouTube URL yielded a valid video ID.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->filled('youtube_url') && ! $this->filled('youtube_id')) {
                    $validator->errors()->add(
                        'youtube_url',
                        'Link YouTube tidak valid. Gunakan format youtube.com/watch?v=..., youtu.be/..., shorts, atau embed.',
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
            'youtube_url.required' => 'Link video YouTube wajib diisi.',
            'youtube_id.unique' => 'Video YouTube tersebut sudah terdaftar di sistem.',
            'title.required' => 'Judul podcast wajib diisi.',
            'slug.unique' => 'Slug URL sudah digunakan oleh episode lain.',
            'thumbnail_url.url' => 'URL thumbnail kustom harus berupa tautan yang valid.',
            'status.required' => 'Status publikasi wajib dipilih.',
        ];
    }
}
