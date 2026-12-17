<?php

namespace App\Http\Controllers;

use App\Models\AudioPodcast;
use App\Models\Podcast;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the home page with database-backed podcasts and audio episodes.
     */
    public function index(): View
    {
        $featuredPodcast = Podcast::query()
            ->published()
            ->featured()
            ->orderByDesc('published_at')
            ->latest('id')
            ->first()
            ?? Podcast::query()
                ->published()
                ->orderByDesc('published_at')
                ->latest('id')
                ->first();

        $newReleases = Podcast::query()
            ->published()
            ->orderByDesc('published_at')
            ->latest('id')
            ->take(8)
            ->get();

        $topViews = Podcast::query()
            ->published()
            ->orderByDesc('view_count')
            ->orderByDesc('published_at')
            ->take(8)
            ->get();

        $audioPodcasts = AudioPodcast::query()
            ->published()
            ->orderByDesc('published_at')
            ->latest('id')
            ->take(5)
            ->get();

        return view('pages.home', [
            'featuredPodcast' => $featuredPodcast,
            'newReleases' => $newReleases,
            'topViews' => $topViews,
            'audioPodcasts' => $audioPodcasts,
        ]);
    }
}
