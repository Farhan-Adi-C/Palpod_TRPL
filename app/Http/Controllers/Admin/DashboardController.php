<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AudioPodcast;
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

        $chartRanges = [
            7 => [
                'short_label' => '7H',
                'heading' => 'Views YouTube (7 Hari Terakhir)',
                'subheading' => 'Distribusi penayangan channel per hari',
                'buckets' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            ],
            28 => [
                'short_label' => '28H',
                'heading' => 'Views YouTube (28 Hari Terakhir)',
                'subheading' => 'Distribusi penayangan channel per minggu',
                'buckets' => ['Mgg 1', 'Mgg 2', 'Mgg 3', 'Mgg 4'],
            ],
            90 => [
                'short_label' => '90H',
                'heading' => 'Views YouTube (90 Hari Terakhir)',
                'subheading' => 'Distribusi penayangan channel per bulan',
                'buckets' => ['Bln 1', 'Bln 2', 'Bln 3'],
            ],
        ];

        $hasSyncedYouTube = Podcast::query()->whereNotNull('metrics_synced_at')->exists();

        return view('admin.dashboard.index', [
            'currentUser' => $currentUser,
            'defaultRange' => 7,
            'chartRanges' => $chartRanges,
            'metrics' => [
                'youtube_views' => $hasSyncedYouTube ? (int) Podcast::query()->sum('view_count') : null,
                'total_podcasts' => Podcast::query()->count(),
                'published_podcasts' => Podcast::query()->published()->count(),
                'total_audio_podcasts' => AudioPodcast::query()->count(),
                'published_audio_podcasts' => AudioPodcast::query()->published()->count(),
            ],
            'upcomingPlans' => [],
        ]);
    }
}
