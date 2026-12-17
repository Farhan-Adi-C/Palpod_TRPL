<?php

namespace App\Http\Requests;

use App\Models\AudioPodcast;
use App\Models\Podcast;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreCommentRequest extends FormRequest
{
    /**
     * Map public form target types to their Eloquent model classes.
     *
     * @var array<string, class-string<Podcast|AudioPodcast>>
     */
    private const TARGET_MAP = [
        'podcast' => Podcast::class,
        'audio_podcast' => AudioPodcast::class,
    ];

    /**
     * Determine if the user is authorized to submit a public guest comment.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Trim text inputs before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'author_name' => trim((string) $this->input('author_name', '')),
            'body' => trim((string) $this->input('body', '')),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'commentable_type' => ['required', 'string', Rule::in(array_keys(self::TARGET_MAP))],
            'commentable_id' => ['required', 'integer', 'min:1'],
            'author_name' => ['required', 'string', 'min:2', 'max:80'],
            'body' => ['required', 'string', 'min:3', 'max:1000'],
            'website' => ['nullable', 'string', 'max:0'],
        ];
    }

    /**
     * Verify the referenced comment target exists and is published.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $targetModel = $this->resolveTarget();

                if ($targetModel === null) {
                    $validator->errors()->add('commentable_id', 'Episode yang dikomentari tidak ditemukan.');
                }
            },
        ];
    }

    /**
     * Resolve the published Podcast or AudioPodcast model targeted by this comment.
     */
    public function resolveTarget(): Podcast|AudioPodcast|null
    {
        $typeKey = (string) $this->input('commentable_type');
        $modelClass = self::TARGET_MAP[$typeKey] ?? null;

        if ($modelClass === null) {
            return null;
        }

        return $modelClass::query()
            ->published()
            ->whereKey((int) $this->input('commentable_id'))
            ->first();
    }

    /**
     * Custom Indonesian validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'author_name.required' => 'Nama Anda wajib diisi.',
            'author_name.min' => 'Nama minimal 2 karakter.',
            'author_name.max' => 'Nama maksimal 80 karakter.',
            'body.required' => 'Komentar tidak boleh kosong.',
            'body.min' => 'Komentar minimal 3 karakter.',
            'body.max' => 'Komentar maksimal 1000 karakter.',
            'website.max' => 'Permintaan komentar ditolak.',
        ];
    }
}
