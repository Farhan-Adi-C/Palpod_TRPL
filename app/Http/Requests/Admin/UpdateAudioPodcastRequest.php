<?php

namespace App\Http\Requests\Admin;

use App\Models\AudioPodcast;

class UpdateAudioPodcastRequest extends BaseAudioPodcastRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $audioPodcast = $this->route('audio_podcast');

        return $audioPodcast instanceof AudioPodcast
            && ($this->user()?->can('update', $audioPodcast) ?? false);
    }

    protected function ignoreAudioPodcastId(): ?int
    {
        /** @var AudioPodcast|null $audioPodcast */
        $audioPodcast = $this->route('audio_podcast');

        return $audioPodcast?->id;
    }
}
