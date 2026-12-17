<?php

namespace App\Http\Requests\Admin;

use App\Models\Podcast;

class UpdatePodcastRequest extends BasePodcastRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $podcast = $this->route('podcast');

        return $podcast instanceof Podcast && ($this->user()?->can('update', $podcast) ?? false);
    }

    protected function ignorePodcastId(): ?int
    {
        /** @var Podcast|null $podcast */
        $podcast = $this->route('podcast');

        return $podcast?->id;
    }
}
