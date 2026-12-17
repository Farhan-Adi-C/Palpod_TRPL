<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AudioPodcast;
use App\Models\Comment;
use App\Models\Podcast;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the role-aware admin dashboard overview.
     */
    public function index(Request $request): View
    {
        /** @var User $currentUser */
        $currentUser = $request->user();

        $allowedRanges = [7, 28, 90];
        $range = (int) $request->query('range', 7);

        if (! in_array($range, $allowedRanges, true)) {
            $range = 7;
        }

        $chartBuckets = match ($range) {
            28 => ['Mgg 1', 'Mgg 2', 'Mgg 3', 'Mgg 4'],
            90 => ['Bln 1', 'Bln 2', 'Bln 3'],
            default => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        };

        $hasSyncedYouTube = Podcast::query()->whereNotNull('metrics_synced_at')->exists();

        $pendingComments = $currentUser->can('viewAny', Comment::class)
            ? Comment::query()
                ->pending()
                ->with('commentable')
                ->latest()
                ->take(5)
                ->get()
            : collect();

        return view('admin.dashboard.index', [
            'currentUser' => $currentUser,
            'range' => $range,
            'chartBuckets' => $chartBuckets,
            'metrics' => [
                'youtube_views' => $hasSyncedYouTube ? (int) Podcast::query()->sum('view_count') : null,
                'total_podcasts' => Podcast::query()->count(),
                'published_podcasts' => Podcast::query()->published()->count(),
                'total_audio_podcasts' => AudioPodcast::query()->count(),
                'published_audio_podcasts' => AudioPodcast::query()->published()->count(),
            ],
            'pendingComments' => $pendingComments,
            'upcomingPlans' => [],
        ]);
    }
}
