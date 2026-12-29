<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\AudioPodcast;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AudioPodcastController extends Controller
{
    /**
     * Display the audio podcast directory (or detail view when ?episode= is provided).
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

        if ($requestedSlug !== '') {
            $activeAudio = $audioPodcasts->firstWhere('slug', $requestedSlug);

            if ($activeAudio !== null) {
                return $this->renderDetail($activeAudio, $audioPodcasts);
            }
        }

        return view('pages.audio-podcast', [
            'audioPodcasts' => $audioPodcasts,
        ]);
    }

    /**
     * Display the detail player and collapsible sidebar for a specific audio episode.
     */
    public function show(AudioPodcast $audioPodcast): View
    {
        abort_unless($audioPodcast->status === ContentStatus::Published, 404);

        $audioPodcast->load('podcast:id,slug,title,youtube_id');

        $audioPodcasts = AudioPodcast::query()
            ->published()
            ->with('podcast:id,slug,title,youtube_id')
            ->orderByDesc('published_at')
            ->latest('id')
            ->get();

        return $this->renderDetail($audioPodcast, $audioPodcasts);
    }

    /**
     * Render the audio podcast detail view.
     *
     * @param  Collection<int, AudioPodcast>  $audioPodcasts
     */
    private function renderDetail(AudioPodcast $activeAudio, Collection $audioPodcasts): View
    {
        $comments = $activeAudio->approvedComments()->get();

        return view('pages.audio-podcast-detail', [
            'audioPodcasts' => $audioPodcasts,
            'activeAudio' => $activeAudio,
            'comments' => $comments,
        ]);
    }
}
