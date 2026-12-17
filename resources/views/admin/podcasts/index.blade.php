@extends('layouts.admin')

@section('title', 'Video Podcast')
@section('heading', 'Video Podcast (YouTube)')
@section('subheading', 'Kelola daftar episode video YouTube yang tampil di website publik')

@section('content')
    <div class="space-y-5 pt-2">

        {{-- Filter & Action Bar --}}
        <div class="flex flex-col justify-between gap-3 rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)] p-4 lg:flex-row lg:items-center">
            <form method="GET" action="{{ route('admin.podcasts.index') }}" class="flex flex-1 flex-wrap items-center gap-2.5">
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari judul atau YouTube ID..."
                       class="h-10 min-w-[200px] flex-1 rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-xs text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">

                <select name="status"
                        class="h-10 rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3 text-xs text-[var(--adm-text)] focus:border-[var(--adm-accent)] focus:outline-none">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" {{ $selectedStatus === $status->value ? 'selected' : '' }}>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                        class="h-10 rounded-xl bg-[var(--adm-elevated)] px-4 text-xs font-medium text-[var(--adm-text)] transition-colors hover:opacity-90">
                    Filter
                </button>

                @if ($search !== '' || $selectedStatus !== '')
                    <a href="{{ route('admin.podcasts.index') }}"
                       class="inline-flex h-10 items-center rounded-xl px-3 text-xs text-[var(--adm-text-muted)] hover:text-[var(--adm-text)]">
                        Reset
                    </a>
                @endif
            </form>

            <a href="{{ route('admin.podcasts.create') }}"
               class="inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-full bg-[var(--adm-accent)] px-5 text-xs font-semibold text-[var(--adm-on-accent)] transition-colors hover:bg-[var(--adm-accent-hover)]">
                <span class="material-symbols-rounded !text-[16px]">add</span>
                <span>Tambah Video Podcast</span>
            </a>
        </div>

        {{-- Table --}}
        @if ($podcasts->isEmpty())
            <x-admin.empty-state
                title="Belum ada video podcast"
                description="Tambahkan link YouTube episode podcast pertama Anda agar tampil di halaman publik Palpod."
            >
                <a href="{{ route('admin.podcasts.create') }}"
                   class="inline-flex h-10 items-center gap-2 rounded-full bg-[var(--adm-accent)] px-5 text-xs font-semibold text-[var(--adm-on-accent)]">
                    <span class="material-symbols-rounded !text-[16px]">add</span>
                    <span>Tambah Video Podcast</span>
                </a>
            </x-admin.empty-state>
        @else
            <div class="overflow-hidden rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)]">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-[var(--adm-border)] bg-[var(--adm-panel)]/70 text-xs uppercase tracking-wider text-[var(--adm-text-subtle)]">
                            <tr>
                                <th class="px-5 py-3.5 font-medium">Episode</th>
                                <th class="px-5 py-3.5 font-medium">Status</th>
                                <th class="px-5 py-3.5 font-medium">Durasi & Terbit</th>
                                <th class="px-5 py-3.5 font-medium">Views</th>
                                <th class="px-5 py-3.5 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--adm-border)]/70">
                            @foreach ($podcasts as $podcast)
                                <tr class="transition-colors hover:bg-[var(--adm-elevated)]/40">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3.5">
                                            <img src="{{ $podcast->resolvedThumbnailUrl('mqdefault') }}"
                                                 alt="{{ $podcast->title }}"
                                                 class="h-12 w-20 shrink-0 rounded-lg border border-[var(--adm-border)] object-cover">
                                            <div class="min-w-0">
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    @if ($podcast->episode_number !== null)
                                                        <span class="rounded bg-[var(--adm-elevated)] px-1.5 py-0.5 text-[10px] font-semibold text-[var(--adm-accent)]">
                                                            EPS {{ $podcast->episode_number }}
                                                        </span>
                                                    @endif
                                                    @if ($podcast->is_featured)
                                                        <span class="rounded bg-[#6a38f3]/15 px-1.5 py-0.5 text-[10px] font-semibold text-[#5224d1] dark:bg-[#d0bcff]/20 dark:text-[#d0bcff]">
                                                            Featured
                                                        </span>
                                                    @endif
                                                    <span class="truncate font-medium text-[var(--adm-text)]">{{ $podcast->title }}</span>
                                                </div>
                                                <p class="mt-0.5 text-xs text-[var(--adm-text-muted)]">
                                                    YouTube ID: <span class="font-mono">{{ $podcast->youtube_id }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $podcast->status->badgeClass() }}">
                                            {{ $podcast->status->label() }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-[var(--adm-text-muted)]">
                                        <p class="font-medium text-[var(--adm-text)]">{{ $podcast->formattedDuration() }}</p>
                                        <p class="mt-0.5">{{ $podcast->published_at?->format('d M Y') ?? 'Belum dijadwalkan' }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-xs font-medium text-[var(--adm-text)]">
                                        {{ number_format($podcast->view_count) }}
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            @if ($podcast->status === \App\Enums\ContentStatus::Published)
                                                <a href="{{ route('podcast.show', $podcast->slug) }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   title="Lihat halaman publik"
                                                   class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[var(--adm-border)] bg-[var(--adm-panel)] text-[var(--adm-text-muted)] transition-colors hover:text-[var(--adm-text)]">
                                                    <span class="material-symbols-rounded !text-[16px]">open_in_new</span>
                                                </a>
                                            @endif
                                            <a href="{{ route('admin.podcasts.edit', $podcast) }}"
                                               class="inline-flex h-8 items-center rounded-full border border-[var(--adm-border)] bg-[var(--adm-elevated)] px-3.5 text-xs font-medium text-[var(--adm-text)] transition-colors hover:border-[var(--adm-accent)]/40">
                                                Edit
                                            </a>
                                            <button type="button"
                                                    data-confirm-delete
                                                    data-delete-action="{{ route('admin.podcasts.destroy', $podcast) }}"
                                                    data-delete-label="video podcast '{{ $podcast->title }}'"
                                                    class="inline-flex h-8 items-center rounded-full border border-rose-500/30 bg-rose-500/10 px-3.5 text-xs font-medium text-rose-600 transition-colors hover:bg-rose-500/20 dark:text-rose-300">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($podcasts->hasPages())
                    <div class="border-t border-[var(--adm-border)] px-5 py-3.5">
                        {{ $podcasts->links() }}
                    </div>
                @endif
            </div>
        @endif

    </div>
@endsection
