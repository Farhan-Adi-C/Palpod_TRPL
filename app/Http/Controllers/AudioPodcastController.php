<?php

namespace App\Http\Controllers;

use App\Models\AudioPodcast;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AudioPodcastController extends Controller
{
    /**
     * Display the Official Spotify Embed audio player and episode directory.
     */
    public function index(Request $request): View
    {
        $requestedSlug = trim((string) $request->query('episode', ''));

        $audioPodcasts = AudioPodcast::query()
            ->published()
            ->with('podcast:id,slug,title,youtube_id')
            ->orderByDesc('published_at')
            ->latest('id')
            ->get();

        $activeAudio = $requestedSlug !== ''
            ? $audioPodcasts->firstWhere('slug', $requestedSlug)
            : $audioPodcasts->first();

        if ($activeAudio === null) {
            $activeAudio = $audioPodcasts->first();
        }

        $comments = $activeAudio !== null
            ? $activeAudio->approvedComments()->get()
            : collect();

        return view('pages.audio-podcast', [
            'audioPodcasts' => $audioPodcasts,
            'activeAudio' => $activeAudio,
            'comments' => $comments,
        ]);
    }
}
