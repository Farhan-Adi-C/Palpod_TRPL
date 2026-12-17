<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\Podcast;
use Illuminate\View\View;

class PodcastController extends Controller
{
    /**
     * Display the specified published podcast detail page with YouTube embed and approved comments.
     */
    public function show(Podcast $podcast): View
    {
        if ($podcast->status !== ContentStatus::Published) {
            abort(404);
        }

        $comments = $podcast->approvedComments()->get();
        $relatedAudio = $podcast->audioPodcasts()->published()->latest('published_at')->first();

        return view('pages.podcast-detail', [
            'podcast' => $podcast,
            'comments' => $comments,
            'relatedAudio' => $relatedAudio,
        ]);
    }
}
