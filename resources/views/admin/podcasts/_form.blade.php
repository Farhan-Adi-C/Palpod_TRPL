@php
    /** @var \App\Models\Podcast|null $podcast */
    $podcast = $podcast ?? null;
    $isEdit = $podcast !== null;
    $defaultYoutubeUrl = $isEdit ? "https://www.youtube.com/watch?v={$podcast->youtube_id}" : '';
    $durationTotal = $podcast?->duration_seconds ?? 0;
    $durationMinutes = intdiv($durationTotal, 60);
    $durationSecondsPart = $durationTotal % 60;
    $selectedStatus = old('status', $podcast?->status->value ?? \App\Enums\ContentStatus::Published->value);
    $isFeatured = (bool) old('is_featured', $podcast?->is_featured ?? false);
@endphp

<div class="space-y-5">
    {{-- YouTube URL & Episode Number --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div class="sm:col-span-2">
            <label for="youtube_url" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                Link Video YouTube <span class="text-rose-500">*</span>
            </label>
            <input id="youtube_url"
                   name="youtube_url"
                   type="url"
                   required
                   value="{{ old('youtube_url', $defaultYoutubeUrl) }}"
                   placeholder="https://www.youtube.com/watch?v=... atau https://youtu.be/..."
                   class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-sm text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">
            <p class="mt-1 text-[11px] text-[var(--adm-text-subtle)]">Mendukung link watch, youtu.be, shorts, atau embed.</p>
            @error('youtube_url')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror
            @error('youtube_id')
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
                   value="{{ old('episode_number', $podcast?->episode_number ?? '') }}"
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
                Judul Podcast <span class="text-rose-500">*</span>
            </label>
            <input id="title"
                   name="title"
                   type="text"
                   required
                   maxlength="255"
                   value="{{ old('title', $podcast?->title ?? '') }}"
                   placeholder="Judul episode podcast"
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
                   value="{{ old('slug', $podcast?->slug ?? '') }}"
                   placeholder="palpod-is-back"
                   class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-sm text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">
            @error('slug')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Subtitle & Custom Thumbnail --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="subtitle" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                Subjudul / Tagline
            </label>
            <input id="subtitle"
                   name="subtitle"
                   type="text"
                   maxlength="255"
                   value="{{ old('subtitle', $podcast?->subtitle ?? '') }}"
                   placeholder="Ringkasan singkat episode"
                   class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-sm text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">
            @error('subtitle')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="thumbnail_url" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                URL Thumbnail Kustom <span class="text-[var(--adm-text-subtle)]">(opsional)</span>
            </label>
            <input id="thumbnail_url"
                   name="thumbnail_url"
                   type="url"
                   maxlength="500"
                   value="{{ old('thumbnail_url', $podcast?->thumbnail_url ?? '') }}"
                   placeholder="Kosongkan untuk pakai thumbnail YouTube"
                   class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-sm text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">
            @error('thumbnail_url')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Description --}}
    <div>
        <label for="description" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
            Deskripsi Episode
        </label>
        <textarea id="description"
                  name="description"
                  rows="5"
                  placeholder="Tulis deskripsi lengkap atau catatan episode..."
                  class="w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] p-3.5 text-sm text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">{{ old('description', $podcast?->description ?? '') }}</textarea>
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
                   value="{{ old('published_at', $podcast?->published_at?->format('Y-m-d\TH:i') ?? '') }}"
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

    {{-- Featured Checkbox --}}
    <div class="rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-panel)] p-4">
        <input type="hidden" name="is_featured" value="0">
        <label for="is_featured" class="flex cursor-pointer items-start gap-3">
            <input id="is_featured"
                   name="is_featured"
                   type="checkbox"
                   value="1"
                   {{ $isFeatured ? 'checked' : '' }}
                   class="mt-0.5 h-4 w-4 rounded border-[var(--adm-border)] bg-[var(--adm-card)] accent-[var(--adm-accent)]">
            <div>
                <span class="block text-sm font-medium text-[var(--adm-text)]">Jadikan Episode Unggulan (Hero)</span>
                <span class="mt-0.5 block text-xs text-[var(--adm-text-muted)]">
                    Episode unggulan terbaru dengan status Terbit akan ditampilkan pada banner Hero di halaman utama dan New Release.
                </span>
            </div>
        </label>
    </div>
</div>
