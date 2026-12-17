<?php

namespace App\Http\Controllers;

use App\Models\Podcast;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewReleaseController extends Controller
{
    /**
     * Display the searchable, sortable, paginated list of published video podcasts.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $sort = (string) $request->query('sort', 'latest');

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

        $podcasts = Podcast::query()
            ->published()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('subtitle', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(
                $sort === 'popular',
                fn ($query) => $query->orderByDesc('view_count')->orderByDesc('published_at'),
                fn ($query) => $query->orderByDesc('published_at')->latest('id'),
            )
            ->paginate(12)
            ->withQueryString();

        return view('pages.new-release', [
            'featuredPodcast' => $featuredPodcast,
            'podcasts' => $podcasts,
            'search' => $search,
            'sort' => $sort === 'popular' ? 'popular' : 'latest',
        ]);
    }
}
