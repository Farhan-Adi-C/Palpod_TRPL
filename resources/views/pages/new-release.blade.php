@extends('layouts.app')

@section('title', 'Palpod - New Release')

@section('topbar')
    @include('components.topbar-new-release')
@endsection

@section('content')
    {{-- ============ Featured / Hero ============ --}}
    @if ($featuredPodcast !== null && $search === '')
        <section class="relative mb-8 h-[340px] overflow-hidden rounded-[28px] bg-[#2b2930] sm:h-[420px]">
            <img src="{{ $featuredPodcast->resolvedThumbnailUrl('maxresdefault') }}"
                 onerror="this.onerror=null;this.src='{{ $featuredPodcast->resolvedThumbnailUrl('hqdefault') }}'"
                 alt="{{ $featuredPodcast->title }}"
                 fetchpriority="high"
                 class="h-full w-full object-cover">

            {{-- Overlay gelap --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/55 via-transparent to-transparent"></div>

            {{-- Konten --}}
            <div class="absolute bottom-4 left-4 right-4 sm:bottom-6 sm:left-6 sm:right-6">
                <h2 class="text-3xl font-medium leading-tight text-white sm:text-[40px] sm:leading-[48px]">
                    {{ $featuredPodcast->title }}
                </h2>
                @if (! empty($featuredPodcast->subtitle))
                    <p class="mt-1 text-xs tracking-[0.4px] text-[#e6e0e9]">{{ $featuredPodcast->subtitle }}</p>
                @endif

                {{-- Chips --}}
                <div class="mt-2.5 flex flex-wrap items-center gap-2.5">
                    @if ($featuredPodcast->published_at !== null)
                        <span class="flex h-8 items-center gap-2 rounded-lg bg-[#1d1b20]/90 px-3 text-sm font-medium tracking-[0.1px] text-white">
                            <span class="material-symbols-rounded !text-[16px]">calendar_today</span>
                            {{ $featuredPodcast->published_at->translatedFormat('d F Y') }}
                        </span>
                    @endif
                    @if ($featuredPodcast->duration_seconds > 0)
                        <span class="flex h-8 items-center gap-2 rounded-lg bg-[#1d1b20]/90 px-3 text-sm font-medium tracking-[0.1px] text-white">
                            <span class="material-symbols-rounded !text-[16px]">schedule</span>
                            {{ $featuredPodcast->formattedDuration() }}
                        </span>
                    @endif
                </div>

                {{-- Play button --}}
                <div class="mt-3">
                    <a href="{{ route('podcast.show', $featuredPodcast->slug) }}"
                       class="inline-flex h-14 items-center gap-2 rounded-full bg-[#d0bcff] px-7 text-sm font-medium tracking-[0.1px] text-[#381e72] transition-colors hover:bg-[#dccdff]">
                        <span class="material-symbols-rounded icon-filled">play_arrow</span>
                        Play Episode
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- ============ Filter & Sort Header ============ --}}
    <section class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-xl font-medium text-[#e6e0e9] sm:text-2xl">
                @if ($search !== '')
                    Hasil pencarian "{{ $search }}"
                @else
                    Semua Episode Video
                @endif
            </h1>
        </div>

        <div class="flex items-center gap-2">
            @if ($search !== '')
                <a href="{{ route('new-release') }}"
                   class="inline-flex h-9 items-center rounded-full border border-[#36343b] px-3.5 text-xs text-[#cac4d0] hover:text-white">
                    Reset Pencarian
                </a>
            @endif

            <div class="inline-flex rounded-full bg-[#211f26] p-1 text-xs">
                <a href="{{ route('new-release', array_filter(['q' => $search, 'sort' => 'latest'])) }}"
                   class="rounded-full px-4 py-1.5 font-medium transition-colors {{ $sort === 'latest' ? 'bg-[#d0bcff] text-[#381e72]' : 'text-[#cac4d0] hover:text-white' }}">
                    Terbaru
                </a>
                <a href="{{ route('new-release', array_filter(['q' => $search, 'sort' => 'popular'])) }}"
                   class="rounded-full px-4 py-1.5 font-medium transition-colors {{ $sort === 'popular' ? 'bg-[#d0bcff] text-[#381e72]' : 'text-[#cac4d0] hover:text-white' }}">
                    Terpopuler
                </a>
            </div>
        </div>
    </section>

    {{-- ============ Daftar Podcast ============ --}}
    <section class="mb-8">
        @if ($podcasts->isNotEmpty())
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($podcasts as $video)
                    <a href="{{ route('podcast.show', $video->slug) }}"
                       class="group overflow-hidden rounded-2xl border border-[#2b2930] bg-[#1d1b20] transition-colors hover:border-[#d0bcff]/40">
                        <div class="relative aspect-video w-full overflow-hidden bg-[#211f26]">
                            <img src="{{ $video->resolvedThumbnailUrl('maxresdefault') }}"
                                 onerror="this.onerror=null;this.src='{{ $video->resolvedThumbnailUrl('hqdefault') }}'"
                                 alt="{{ $video->title }}"
                                 loading="lazy"
                                 class="h-full w-full object-cover transition-transform duration-200 group-hover:scale-105">
                        </div>
                        <div class="p-3.5">
                            <div class="flex items-center gap-2 text-[11px] text-[#cac4d0]">
                                @if ($video->episode_number !== null)
                                    <span class="rounded bg-[#2b2930] px-1.5 py-0.5 font-semibold text-[#d0bcff]">
                                        EPS {{ $video->episode_number }}
                                    </span>
                                @endif
                                <span>{{ $video->published_at?->translatedFormat('d M Y') ?? '-' }}</span>
                                @if ($video->duration_seconds > 0)
                                    <span>• {{ $video->formattedDuration() }}</span>
                                @endif
                            </div>
                            <h3 class="mt-2 line-clamp-2 text-sm font-medium text-[#e6e0e9] group-hover:text-white">
                                {{ $video->title }}
                            </h3>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($podcasts->hasPages())
                <div class="mt-8">
                    {{ $podcasts->links() }}
                </div>
            @endif
        @else
            <div class="rounded-2xl border border-dashed border-[#36343b] bg-[#1d1b20] px-6 py-12 text-center">
                <p class="text-sm font-medium text-[#e6e0e9]">Belum ada episode video yang cocok.</p>
                <p class="mt-1 text-xs text-[#938f99]">
                    @if ($search !== '')
                        Coba gunakan kata kunci lain atau reset pencarian.
                    @else
                        Episode yang diterbitkan oleh tim Palpod akan tampil di halaman ini.
                    @endif
                </p>
            </div>
        @endif
    </section>
@endsection
