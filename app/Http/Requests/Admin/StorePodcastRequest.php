<?php

namespace App\Http\Requests\Admin;

use App\Models\Podcast;

class StorePodcastRequest extends BasePodcastRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', Podcast::class) ?? false;
    }

    protected function ignorePodcastId(): ?int
    {
        return null;
    }
}
