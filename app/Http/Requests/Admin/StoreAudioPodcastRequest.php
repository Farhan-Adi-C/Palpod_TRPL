<?php

namespace App\Http\Requests\Admin;

use App\Models\AudioPodcast;

class StoreAudioPodcastRequest extends BaseAudioPodcastRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', AudioPodcast::class) ?? false;
    }

    protected function ignoreAudioPodcastId(): ?int
    {
        return null;
    }
}
