<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePodcastRequest;
use App\Http\Requests\Admin\UpdatePodcastRequest;
use App\Models\Podcast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PodcastController extends Controller
{
    /**
     * Display a paginated list of video podcasts in admin.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Podcast::class);

        $search = trim((string) $request->query('q', ''));
        $statusFilter = ContentStatus::tryFrom((string) $request->query('status', ''));

        $podcasts = Podcast::query()
            ->with('creator:id,name')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('youtube_id', 'like', "%{$search}%");
                });
            })
            ->when($statusFilter !== null, fn ($query) => $query->where('status', $statusFilter))
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.podcasts.index', [
            'podcasts' => $podcasts,
            'statuses' => ContentStatus::cases(),
            'search' => $search,
            'selectedStatus' => $statusFilter?->value ?? '',
        ]);
    }

    /**
     * Show the form for creating a new video podcast.
     */
    public function create(): View
    {
        Gate::authorize('create', Podcast::class);

        return view('admin.podcasts.create', [
            'statuses' => ContentStatus::cases(),
        ]);
    }

    /**
     * Store a newly created video podcast.
     */
    public function store(StorePodcastRequest $request): RedirectResponse
    {
        $payload = $request->validated();
        $payload['created_by'] = $request->user()?->id;

        if (($payload['status'] ?? null) === ContentStatus::Published->value && empty($payload['published_at'])) {
            $payload['published_at'] = now();
        }

        Podcast::query()->create($payload);

        return redirect()
            ->route('admin.podcasts.index')
            ->with('success', 'Video podcast berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified video podcast.
     */
    public function edit(Podcast $podcast): View
    {
        Gate::authorize('update', $podcast);

        return view('admin.podcasts.edit', [
            'podcast' => $podcast,
            'statuses' => ContentStatus::cases(),
        ]);
    }

    /**
     * Update the specified video podcast.
     */
    public function update(UpdatePodcastRequest $request, Podcast $podcast): RedirectResponse
    {
        $payload = $request->validated();

        if (($payload['status'] ?? null) === ContentStatus::Published->value && empty($payload['published_at'])) {
            $payload['published_at'] = $podcast->published_at ?? now();
        }

        $podcast->update($payload);

        return redirect()
            ->route('admin.podcasts.index')
            ->with('success', 'Data video podcast berhasil diperbarui.');
    }

    /**
     * Remove the specified video podcast.
     */
    public function destroy(Podcast $podcast): RedirectResponse
    {
        Gate::authorize('delete', $podcast);

        $podcast->comments()->delete();
        $podcast->delete();

        return redirect()
            ->route('admin.podcasts.index')
            ->with('success', 'Video podcast berhasil dihapus.');
    }
}
