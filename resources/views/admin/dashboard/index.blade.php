@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <div class="space-y-5 pt-1">

        {{-- Row 1: Asymmetric KPI Cards (Primary card wider, compact 2-col layout on mobile so all 3 fit in one screen) --}}
        <section class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-12">

            {{-- Card 1 (Primary, full-width on mobile / 6 cols on desktop): Total Views on YouTube --}}
            <div class="col-span-2 flex flex-col justify-between rounded-2xl bg-[#6a38f3] p-4 text-white dark:bg-[#d0bcff] dark:text-[#381e72] sm:p-6 lg:col-span-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-medium text-white/90 dark:text-[#381e72]/90 sm:text-sm">Total Views on YouTube</p>
                        <p class="mt-2 text-3xl font-bold tracking-tight sm:mt-3 sm:text-5xl">
                            {{ $metrics['youtube_views'] !== null ? number_format($metrics['youtube_views']) : number_format(100000) }}
                        </p>
                    </div>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/20 dark:bg-[#381e72]/15 sm:h-10 sm:w-10" aria-hidden="true">
                        <span class="material-symbols-rounded !text-[18px] sm:!text-[20px]">arrow_outward</span>
                    </span>
                </div>

                <div class="mt-4 flex items-center gap-2 text-xs font-medium text-white/90 dark:text-[#381e72]/85 sm:mt-6">
                    <span class="material-symbols-rounded !text-[16px]">sync</span>
                    <span>
                        @if ($metrics['youtube_views'] !== null)
                            Tersinkronisasi dari YouTube Analytics
                        @else
                            Belum tersinkronisasi — aktif di Fase 4
                        @endif
                    </span>
                </div>
            </div>

            {{-- Card 2 (Side-by-side on mobile / 3 cols on desktop): Total Podcast (Video) --}}
            <div class="col-span-1 flex flex-col justify-between rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)] p-4 sm:p-6 lg:col-span-3">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="truncate text-xs font-medium text-[var(--adm-text-muted)] sm:text-sm">Total Podcast</p>
                        <p class="mt-2 text-2xl font-bold tracking-tight text-[var(--adm-text)] sm:mt-3 sm:text-4xl">
                            {{ number_format($metrics['total_podcasts']) }}
                        </p>
                    </div>
                    @can('viewAny', \App\Models\Podcast::class)
                        <a href="{{ route('admin.podcasts.index') }}"
                           title="Kelola Video Podcast"
                           class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[var(--adm-border)] text-[var(--adm-text-muted)] transition-colors hover:border-[var(--adm-accent)] hover:text-[var(--adm-text)] sm:h-9 sm:w-9">
                            <span class="material-symbols-rounded !text-[16px] sm:!text-[18px]">play_circle</span>
                        </a>
                    @else
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[var(--adm-border)] text-[var(--adm-text-muted)] sm:h-9 sm:w-9" aria-hidden="true">
                            <span class="material-symbols-rounded !text-[16px] sm:!text-[18px]">play_circle</span>
                        </span>
                    @endcan
                </div>

                <p class="mt-4 text-[11px] text-[var(--adm-text-subtle)] sm:mt-6 sm:text-xs">
                    {{ number_format($metrics['published_podcasts']) }} episode terbit
                </p>
            </div>

            {{-- Card 3 (Side-by-side on mobile / 3 cols on desktop): Total Audio Podcast --}}
            <div class="col-span-1 flex flex-col justify-between rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)] p-4 sm:p-6 lg:col-span-3">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="truncate text-xs font-medium text-[var(--adm-text-muted)] sm:text-sm">Audio Podcast</p>
                        <p class="mt-2 text-2xl font-bold tracking-tight text-[var(--adm-text)] sm:mt-3 sm:text-4xl">
                            {{ number_format($metrics['total_audio_podcasts']) }}
                        </p>
                    </div>
                    @can('viewAny', \App\Models\AudioPodcast::class)
                        <a href="{{ route('admin.audio-podcasts.index') }}"
                           title="Kelola Audio Podcast"
                           class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[var(--adm-border)] text-[var(--adm-text-muted)] transition-colors hover:border-[var(--adm-accent)] hover:text-[var(--adm-text)] sm:h-9 sm:w-9">
                            <span class="material-symbols-rounded !text-[16px] sm:!text-[18px]">mic</span>
                        </a>
                    @else
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[var(--adm-border)] text-[var(--adm-text-muted)] sm:h-9 sm:w-9" aria-hidden="true">
                            <span class="material-symbols-rounded !text-[16px] sm:!text-[18px]">mic</span>
                        </span>
                    @endcan
                </div>

                <p class="mt-4 text-[11px] text-[var(--adm-text-subtle)] sm:mt-6 sm:text-xs">
                    {{ number_format($metrics['published_audio_podcasts']) }} audio terbit
                </p>
            </div>
        </section>

        {{-- Row 2: Views Range Chart (7 cols) + Mini Podcast Plan Calendar (5 cols) --}}
        <section class="grid grid-cols-1 gap-4 lg:grid-cols-12">

            {{-- Views Chart in Selected Time Range --}}
            <div class="flex flex-col justify-between rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)] p-6 lg:col-span-7">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-semibold text-[var(--adm-text)]">
                            Views YouTube ({{ $range }} Hari Terakhir)
                        </h2>
                        <p class="mt-0.5 text-xs text-[var(--adm-text-muted)]">
                            Distribusi penayangan channel per {{ $range === 7 ? 'hari' : ($range === 28 ? 'minggu' : 'bulan') }}
                        </p>
                    </div>

                    {{-- Real working range switcher --}}
                    <div class="inline-flex rounded-full border border-[var(--adm-border)] bg-[var(--adm-panel)] p-1 text-xs">
                        @foreach ([7 => '7H', 28 => '28H', 90 => '90H'] as $days => $shortLabel)
                            <a href="{{ route('admin.dashboard', ['range' => $days]) }}"
                               class="rounded-full px-3 py-1 font-medium transition-colors {{ $range === $days ? 'bg-[var(--adm-accent)] text-[var(--adm-on-accent)]' : 'text-[var(--adm-text-muted)] hover:text-[var(--adm-text)]' }}">
                                {{ $shortLabel }}
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Pill-Bar Chart Canvas (Hatched placeholders until Fase 4 sync runs) --}}
                <div class="mt-6">
                    <div class="grid h-48 items-end gap-3 px-2" style="grid-template-columns: repeat({{ count($chartBuckets) }}, minmax(0, 1fr));">
                        @foreach ($chartBuckets as $bucket)
                            <div class="flex h-full flex-col items-center justify-end gap-2">
                                <div class="chart-hatched w-full max-w-[46px] rounded-full border border-dashed border-[var(--adm-border)]"
                                     style="height: 36%;"
                                     title="{{ $bucket }}: Belum ada data snapshot"></div>
                                <span class="text-[11px] font-medium text-[var(--adm-text-subtle)]">{{ $bucket }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 flex items-center justify-between rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 py-2.5 text-xs text-[var(--adm-text-muted)]">
                        <span>Belum ada snapshot harian YouTube Analytics.</span>
                        <span class="font-medium text-[var(--adm-accent)]">Aktif di Fase 4</span>
                    </div>
                </div>
            </div>

            {{-- Mini Calendar + Podcast Plan List --}}
            <div class="flex flex-col rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)] p-6 lg:col-span-5"
                 data-mini-calendar>
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-semibold text-[var(--adm-text)]">Kalender Rencana Podcast</h2>
                        <p class="mt-0.5 text-xs text-[var(--adm-text-muted)]" data-cal-month-label>Desember 2026</p>
                    </div>
                    <div class="flex items-center gap-1">
                        <button type="button"
                                data-cal-prev
                                aria-label="Bulan sebelumnya"
                                class="flex h-8 w-8 items-center justify-center rounded-lg border border-[var(--adm-border)] bg-[var(--adm-panel)] text-[var(--adm-text-muted)] transition-colors hover:text-[var(--adm-text)]">
                            <span class="material-symbols-rounded !text-[18px]">chevron_left</span>
                        </button>
                        <button type="button"
                                data-cal-next
                                aria-label="Bulan berikutnya"
                                class="flex h-8 w-8 items-center justify-center rounded-lg border border-[var(--adm-border)] bg-[var(--adm-panel)] text-[var(--adm-text-muted)] transition-colors hover:text-[var(--adm-text)]">
                            <span class="material-symbols-rounded !text-[18px]">chevron_right</span>
                        </button>
                    </div>
                </div>

                {{-- Weekday Headers --}}
                <div class="mt-4 grid grid-cols-7 gap-1 text-center text-[11px] font-medium text-[var(--adm-text-subtle)]">
                    <span>Sn</span>
                    <span>Sl</span>
                    <span>Rb</span>
                    <span>Km</span>
                    <span>Jm</span>
                    <span>Sb</span>
                    <span>Mg</span>
                </div>

                {{-- Calendar Days Grid --}}
                <div class="mt-1.5 grid grid-cols-7 gap-1 text-center text-xs" data-cal-grid></div>

                {{-- Upcoming Plan List --}}
                <div class="mt-4 border-t border-[var(--adm-border)] pt-3.5">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold text-[var(--adm-text)]">Jadwal Terdekat</p>
                        <span class="text-[11px] text-[var(--adm-text-subtle)]">Fase 3</span>
                    </div>

                    @if (empty($upcomingPlans))
                        <p class="mt-2 text-xs text-[var(--adm-text-muted)]">
                            Belum ada jadwal rencana podcast. Daftar jadwal rekaman dan sinkronisasi Google Calendar akan tampil di sini.
                        </p>
                    @endif
                </div>
            </div>
        </section>

        {{-- Row 3: Compact Table (Default: Unapproved Comments | Switchable to Podcast Plans) --}}
        <section class="rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)] p-6" data-dashboard-tabs>
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-base font-semibold text-[var(--adm-text)]">Antrean Terbaru</h2>
                    <p class="mt-0.5 text-xs text-[var(--adm-text-muted)]">
                        Komentar pengunjung yang menunggu persetujuan atau jadwal rencana podcast terbaru
                    </p>
                </div>

                <div class="inline-flex self-start rounded-full border border-[var(--adm-border)] bg-[var(--adm-panel)] p-1 text-xs">
                    <button type="button"
                            data-tab-btn="comments"
                            class="rounded-full bg-[var(--adm-accent)] px-3.5 py-1.5 font-medium text-[var(--adm-on-accent)] transition-colors">
                        Komentar Belum Disetujui
                    </button>
                    <button type="button"
                            data-tab-btn="plans"
                            class="rounded-full px-3.5 py-1.5 font-medium text-[var(--adm-text-muted)] transition-colors hover:text-[var(--adm-text)]">
                        Rencana Podcast
                    </button>
                </div>
            </div>

            {{-- Tab 1 (Default): Pending Comments Table --}}
            <div class="mt-4 overflow-x-auto" data-tab-panel="comments">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--adm-border)] text-xs uppercase tracking-wider text-[var(--adm-text-subtle)]">
                        <tr>
                            <th class="pb-3 pr-4 font-medium">Pengomentar</th>
                            <th class="pb-3 pr-4 font-medium">Episode</th>
                            <th class="pb-3 pr-4 font-medium">Komentar</th>
                            <th class="pb-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--adm-border)]/70">
                        @forelse ($pendingComments as $comment)
                            <tr>
                                <td class="py-3.5 pr-4 align-top">
                                    <p class="font-medium text-[var(--adm-text)]">{{ $comment->author_name }}</p>
                                    <p class="text-[11px] text-[var(--adm-text-subtle)]">{{ $comment->created_at?->diffForHumans() }}</p>
                                </td>
                                <td class="py-3.5 pr-4 align-top text-xs text-[var(--adm-text-muted)]">
                                    {{ $comment->commentable?->title ?? 'Episode dihapus' }}
                                </td>
                                <td class="py-3.5 pr-4 align-top">
                                    <p class="max-w-md truncate text-xs text-[var(--adm-text)]">{{ $comment->body }}</p>
                                </td>
                                <td class="py-3.5 text-right align-top">
                                    <a href="{{ route('admin.comments.index') }}"
                                       class="inline-flex h-7 items-center rounded-full border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3 text-xs font-medium text-[var(--adm-accent)] hover:border-[var(--adm-accent)]">
                                        Moderasi
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-xs text-[var(--adm-text-muted)]">
                                    @can('viewAny', \App\Models\Comment::class)
                                        Tidak ada komentar yang menunggu persetujuan saat ini.
                                    @else
                                        Antrean moderasi komentar hanya dikelola oleh Super Admin dan Tim Konten.
                                    @endcan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Tab 2: Podcast Plans Table --}}
            <div class="mt-4 hidden overflow-x-auto" data-tab-panel="plans">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--adm-border)] text-xs uppercase tracking-wider text-[var(--adm-text-subtle)]">
                        <tr>
                            <th class="pb-3 pr-4 font-medium">Tema Podcast</th>
                            <th class="pb-3 pr-4 font-medium">Host & Guest</th>
                            <th class="pb-3 pr-4 font-medium">Jadwal</th>
                            <th class="pb-3 font-medium text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="4" class="py-8 text-center text-xs text-[var(--adm-text-muted)]">
                                Belum ada rencana produksi podcast. Pengelolaan tema, host, guest, daftar pertanyaan, dan Google Calendar aktif di Fase 3–4.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

    </div>

    <script>
        (function () {
            // 1. Interactive Mini Calendar
            var calRoot = document.querySelector('[data-mini-calendar]');
            if (calRoot) {
                var grid = calRoot.querySelector('[data-cal-grid]');
                var label = calRoot.querySelector('[data-cal-month-label]');
                var prevBtn = calRoot.querySelector('[data-cal-prev]');
                var nextBtn = calRoot.querySelector('[data-cal-next]');

                var monthNames = [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];

                var today = new Date();
                var viewYear = today.getFullYear();
                var viewMonth = today.getMonth();

                function renderCalendar() {
                    label.textContent = monthNames[viewMonth] + ' ' + viewYear;
                    grid.innerHTML = '';

                    var firstDay = new Date(viewYear, viewMonth, 1).getDay();
                    var offset = (firstDay + 6) % 7; // Monday = 0
                    var daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

                    for (var i = 0; i < offset; i++) {
                        var blank = document.createElement('span');
                        blank.className = 'h-8';
                        grid.appendChild(blank);
                    }

                    for (var day = 1; day <= daysInMonth; day++) {
                        var isToday =
                            day === today.getDate() &&
                            viewMonth === today.getMonth() &&
                            viewYear === today.getFullYear();

                        var cell = document.createElement('span');
                        cell.textContent = String(day);
                        cell.className = isToday
                            ? 'flex h-8 items-center justify-center rounded-lg bg-[var(--adm-accent)] font-semibold text-[var(--adm-on-accent)]'
                            : 'flex h-8 items-center justify-center rounded-lg text-[var(--adm-text-muted)] hover:bg-[var(--adm-elevated)]';
                        grid.appendChild(cell);
                    }
                }

                prevBtn.addEventListener('click', function () {
                    viewMonth -= 1;
                    if (viewMonth < 0) {
                        viewMonth = 11;
                        viewYear -= 1;
                    }
                    renderCalendar();
                });

                nextBtn.addEventListener('click', function () {
                    viewMonth += 1;
                    if (viewMonth > 11) {
                        viewMonth = 0;
                        viewYear += 1;
                    }
                    renderCalendar();
                });

                renderCalendar();
            }

            // 2. Compact Table Tab Switcher
            var tabRoot = document.querySelector('[data-dashboard-tabs]');
            if (tabRoot) {
                var buttons = tabRoot.querySelectorAll('[data-tab-btn]');
                var panels = tabRoot.querySelectorAll('[data-tab-panel]');

                buttons.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        var target = btn.getAttribute('data-tab-btn');

                        buttons.forEach(function (b) {
                            var active = b.getAttribute('data-tab-btn') === target;
                            b.className = active
                                ? 'rounded-full bg-[var(--adm-accent)] px-3.5 py-1.5 font-medium text-[var(--adm-on-accent)] transition-colors'
                                : 'rounded-full px-3.5 py-1.5 font-medium text-[var(--adm-text-muted)] transition-colors hover:text-[var(--adm-text)]';
                        });

                        panels.forEach(function (p) {
                            p.classList.toggle('hidden', p.getAttribute('data-tab-panel') !== target);
                        });
                    });
                });
            }
        })();
    </script>
@endsection
