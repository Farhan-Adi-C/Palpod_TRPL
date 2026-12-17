<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAudioPodcastRequest;
use App\Http\Requests\Admin\UpdateAudioPodcastRequest;
use App\Models\AudioPodcast;
use App\Models\Podcast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AudioPodcastController extends Controller
{
    /**
     * Display a paginated list of audio podcasts in admin.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', AudioPodcast::class);

        $search = trim((string) $request->query('q', ''));
        $statusFilter = ContentStatus::tryFrom((string) $request->query('status', ''));

        $audioPodcasts = AudioPodcast::query()
            ->with(['podcast:id,title,slug', 'creator:id,name'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('spotify_episode_id', 'like', "%{$search}%");
                });
            })
            ->when($statusFilter !== null, fn ($query) => $query->where('status', $statusFilter))
            ->orderByDesc('published_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.audio-podcasts.index', [
            'audioPodcasts' => $audioPodcasts,
            'statuses' => ContentStatus::cases(),
            'search' => $search,
            'selectedStatus' => $statusFilter?->value ?? '',
        ]);
    }

    /**
     * Show the form for creating a new audio podcast.
     */
    public function create(): View
    {
        Gate::authorize('create', AudioPodcast::class);

        return view('admin.audio-podcasts.create', [
            'statuses' => ContentStatus::cases(),
            'videoPodcasts' => Podcast::query()->orderByDesc('published_at')->get(['id', 'title', 'episode_number']),
        ]);
    }

    /**
     * Store a newly created audio podcast.
     */
    public function store(StoreAudioPodcastRequest $request): RedirectResponse
    {
        $payload = $request->validated();
        $payload['created_by'] = $request->user()?->id;

        if ($request->hasFile('cover_image')) {
            $payload['cover_image_path'] = $request->file('cover_image')->store('audio-covers', 'public');
        }

        if (($payload['status'] ?? null) === ContentStatus::Published->value && empty($payload['published_at'])) {
            $payload['published_at'] = now();
        }

        unset($payload['cover_image'], $payload['remove_cover_image']);

        AudioPodcast::query()->create($payload);

        return redirect()
            ->route('admin.audio-podcasts.index')
            ->with('success', 'Audio podcast berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified audio podcast.
     */
    public function edit(AudioPodcast $audioPodcast): View
    {
        Gate::authorize('update', $audioPodcast);

        return view('admin.audio-podcasts.edit', [
            'audioPodcast' => $audioPodcast,
            'statuses' => ContentStatus::cases(),
            'videoPodcasts' => Podcast::query()->orderByDesc('published_at')->get(['id', 'title', 'episode_number']),
        ]);
    }

    /**
     * Update the specified audio podcast.
     */
    public function update(UpdateAudioPodcastRequest $request, AudioPodcast $audioPodcast): RedirectResponse
    {
        $payload = $request->validated();

        if ($request->boolean('remove_cover_image') && $audioPodcast->cover_image_path !== null) {
            Storage::disk('public')->delete($audioPodcast->cover_image_path);
            $payload['cover_image_path'] = null;
        }

        if ($request->hasFile('cover_image')) {
            if ($audioPodcast->cover_image_path !== null) {
                Storage::disk('public')->delete($audioPodcast->cover_image_path);
            }

            $payload['cover_image_path'] = $request->file('cover_image')->store('audio-covers', 'public');
        }

        if (($payload['status'] ?? null) === ContentStatus::Published->value && empty($payload['published_at'])) {
            $payload['published_at'] = $audioPodcast->published_at ?? now();
        }

        unset($payload['cover_image'], $payload['remove_cover_image']);

        $audioPodcast->update($payload);

        return redirect()
            ->route('admin.audio-podcasts.index')
            ->with('success', 'Data audio podcast berhasil diperbarui.');
    }

    /**
     * Remove the specified audio podcast and its uploaded cover image.
     */
    public function destroy(AudioPodcast $audioPodcast): RedirectResponse
    {
        Gate::authorize('delete', $audioPodcast);

        if ($audioPodcast->cover_image_path !== null) {
            Storage::disk('public')->delete($audioPodcast->cover_image_path);
        }

        $audioPodcast->comments()->delete();
        $audioPodcast->delete();

        return redirect()
            ->route('admin.audio-podcasts.index')
            ->with('success', 'Audio podcast berhasil dihapus.');
    }
}
