@php
    /** @var \App\Models\AudioPodcast|null $audioPodcast */
    $audioPodcast = $audioPodcast ?? null;
    $isEdit = $audioPodcast !== null;
    $defaultSpotifyUrl = $isEdit ? "https://open.spotify.com/episode/{$audioPodcast->spotify_episode_id}" : '';
    $durationTotal = $audioPodcast?->duration_seconds ?? 0;
    $durationMinutes = intdiv($durationTotal, 60);
    $durationSecondsPart = $durationTotal % 60;
    $selectedStatus = old('status', $audioPodcast?->status->value ?? \App\Enums\ContentStatus::Published->value);
    $selectedPodcastId = (string) old('podcast_id', $audioPodcast?->podcast_id ?? '');
@endphp

<div class="space-y-5">
    {{-- Spotify URL & Episode Number --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div class="sm:col-span-2">
            <label for="spotify_url" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                Link Episode Spotify <span class="text-rose-500">*</span>
            </label>
            <input id="spotify_url"
                   name="spotify_url"
                   type="url"
                   required
                   value="{{ old('spotify_url', $defaultSpotifyUrl) }}"
                   placeholder="https://open.spotify.com/episode/..."
                   class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-sm text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">
            <p class="mt-1 text-[11px] text-[var(--adm-text-subtle)]">Salin link episode langsung dari Spotify (open.spotify.com/episode/...).</p>
            @error('spotify_url')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror
            @error('spotify_episode_id')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="episode_number" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                Nomor Episode
            </label>
            <input id="episode_number"
                   name="episode_number"
                   type="number"
                   min="1"
                   value="{{ old('episode_number', $audioPodcast?->episode_number ?? '') }}"
                   placeholder="Contoh: 1"
                   class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-sm text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">
            @error('episode_number')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Title & Slug --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="title" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                Judul Audio Podcast <span class="text-rose-500">*</span>
            </label>
            <input id="title"
                   name="title"
                   type="text"
                   required
                   maxlength="255"
                   value="{{ old('title', $audioPodcast?->title ?? '') }}"
                   placeholder="Judul episode audio"
                   class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-sm text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">
            @error('title')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="slug" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                Slug URL <span class="text-[var(--adm-text-subtle)]">(otomatis jika dikosongkan)</span>
            </label>
            <input id="slug"
                   name="slug"
                   type="text"
                   maxlength="180"
                   value="{{ old('slug', $audioPodcast?->slug ?? '') }}"
                   placeholder="judul-audio-podcast"
                   class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-sm text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">
            @error('slug')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Linked Video Podcast & Cover Upload --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="podcast_id" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                Tautkan ke Video Podcast <span class="text-[var(--adm-text-subtle)]">(opsional)</span>
            </label>
            <select id="podcast_id"
                    name="podcast_id"
                    class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-sm text-[var(--adm-text)] focus:border-[var(--adm-accent)] focus:outline-none">
                <option value="">Tidak ditautkan</option>
                @foreach ($videoPodcasts as $video)
                    <option value="{{ $video->id }}" {{ $selectedPodcastId === (string) $video->id ? 'selected' : '' }}>
                        {{ $video->episode_number ? "EPS {$video->episode_number} — " : '' }}{{ $video->title }}
                    </option>
                @endforeach
            </select>
            @error('podcast_id')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="cover_image" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                Cover Gambar <span class="text-[var(--adm-text-subtle)]">(opsional, maks 2 MB)</span>
            </label>
            <input id="cover_image"
                   name="cover_image"
                   type="file"
                   accept="image/jpeg,image/png,image/webp"
                   class="block h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3 py-2 text-xs text-[var(--adm-text-muted)] file:mr-3 file:rounded-lg file:border-0 file:bg-[var(--adm-elevated)] file:px-3 file:py-1 file:text-xs file:font-medium file:text-[var(--adm-text)]">
            @error('cover_image')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror

            @if ($isEdit && $audioPodcast->coverImageUrl() !== null)
                <div class="mt-2.5 flex items-center gap-3">
                    <img src="{{ $audioPodcast->coverImageUrl() }}"
                         alt="{{ $audioPodcast->title }}"
                         class="h-12 w-12 rounded-lg border border-[var(--adm-border)] object-cover">
                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-rose-500 dark:text-rose-300">
                        <input type="checkbox" name="remove_cover_image" value="1" class="accent-rose-500">
                        <span>Hapus cover saat ini</span>
                    </label>
                </div>
            @endif
        </div>
    </div>

    {{-- Description --}}
    <div>
        <label for="description" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
            Deskripsi Episode
        </label>
        <textarea id="description"
                  name="description"
                  rows="4"
                  placeholder="Deskripsi ringkas episode audio..."
                  class="w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] p-3.5 text-sm text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">{{ old('description', $audioPodcast?->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
        @enderror
    </div>

    {{-- Published At, Duration, Status --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div>
            <label for="published_at" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                Tanggal Terbit
            </label>
            <input id="published_at"
                   name="published_at"
                   type="datetime-local"
                   value="{{ old('published_at', $audioPodcast?->published_at?->format('Y-m-d\TH:i') ?? '') }}"
                   class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-sm text-[var(--adm-text)] focus:border-[var(--adm-accent)] focus:outline-none">
            @error('published_at')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                Durasi (Menit : Detik)
            </label>
            <div class="grid grid-cols-2 gap-2">
                <input name="duration_minutes"
                       type="number"
                       min="0"
                       max="1440"
                       value="{{ old('duration_minutes', $durationMinutes) }}"
                       placeholder="Menit"
                       class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3 text-sm text-[var(--adm-text)] focus:border-[var(--adm-accent)] focus:outline-none">
                <input name="duration_seconds_part"
                       type="number"
                       min="0"
                       max="59"
                       value="{{ old('duration_seconds_part', $durationSecondsPart) }}"
                       placeholder="Detik"
                       class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3 text-sm text-[var(--adm-text)] focus:border-[var(--adm-accent)] focus:outline-none">
            </div>
        </div>

        <div>
            <label for="status" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                Status Publikasi <span class="text-rose-500">*</span>
            </label>
            <select id="status"
                    name="status"
                    required
                    class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-sm text-[var(--adm-text)] focus:border-[var(--adm-accent)] focus:outline-none">
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" {{ $selectedStatus === $status->value ? 'selected' : '' }}>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>
