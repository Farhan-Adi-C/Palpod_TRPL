@extends('layouts.app')

@section('title', 'Palpod - Home')

@section('topbar')
    @include('components.topbar')
@endsection

@section('content')
    {{-- ============ Featured / Hero ============ --}}
    @if ($featuredPodcast !== null)
        <section class="relative mb-8 h-[360px] overflow-hidden rounded-[28px] bg-[#2b2930] sm:h-[440px] lg:h-[420px]">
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

                {{-- Primary CTA: Play --}}
                <div class="mt-3 flex items-center gap-2">
                    <a href="{{ route('podcast.show', $featuredPodcast->slug) }}"
                       class="flex h-14 items-center gap-2 rounded-full bg-[#d0bcff] px-7 text-sm font-medium tracking-[0.1px] text-[#381e72] transition-colors hover:bg-[#dccdff]">
                        <span class="material-symbols-rounded icon-filled">play_arrow</span>
                        Play Episode
                    </a>
                </div>
            </div>
        </section>
    @else
        <section class="mb-8 flex flex-col items-start justify-center rounded-[28px] border border-[#2b2930] bg-[#1d1b20] px-6 py-12 sm:px-10">
            <h2 class="text-2xl font-medium text-white sm:text-3xl">Selamat datang di Palpod</h2>
            <p class="mt-2 max-w-xl text-sm text-[#cac4d0]">
                Belum ada episode video podcast yang diterbitkan saat ini. Silakan tambahkan episode melalui Dashboard Admin.
            </p>
        </section>
    @endif

    {{-- ============ New Release ============ --}}
    <section class="mb-8">
        <a href="{{ route('new-release') }}" class="mb-6 inline-flex h-7 items-center gap-3 text-[#e6e0e9] transition-colors hover:text-[#d0bcff]">
            <h3 class="text-[22px] leading-7">New Release</h3>
            <span class="material-symbols-rounded">arrow_forward</span>
        </a>

        @if ($newReleases->isNotEmpty())
            <div class="-ml-2 -mr-4 flex gap-3 overflow-x-auto px-2 pb-2 sm:-mr-6 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                @foreach ($newReleases as $video)
                    <a href="{{ route('podcast.show', $video->slug) }}"
                       title="{{ $video->title }}"
                       class="group relative block aspect-video w-[280px] shrink-0 overflow-hidden rounded-3xl bg-[#211f26] sm:w-[362px]">
                        <img src="{{ $video->resolvedThumbnailUrl('maxresdefault') }}"
                             onerror="this.onerror=null;this.src='{{ $video->resolvedThumbnailUrl('hqdefault') }}'"
                             alt="{{ $video->title }}"
                             loading="lazy"
                             class="h-full w-full object-cover transition-transform duration-200 group-hover:scale-105">
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent p-4">
                            <p class="truncate text-sm font-medium text-white">{{ $video->title }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-sm text-[#938f99]">Belum ada rilis video terbaru.</p>
        @endif
    </section>

    {{-- ============ Top View ============ --}}
    <section class="mb-8">
        <a href="{{ route('new-release', ['sort' => 'popular']) }}" class="mb-6 inline-flex h-7 items-center gap-3 text-[#e6e0e9] transition-colors hover:text-[#d0bcff]">
            <h3 class="text-[22px] leading-7">Top View</h3>
            <span class="material-symbols-rounded">arrow_forward</span>
        </a>

        @if ($topViews->isNotEmpty())
            <div class="-ml-2 -mr-4 flex gap-3 overflow-x-auto px-2 pb-2 sm:-mr-6 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                @foreach ($topViews as $video)
                    <a href="{{ route('podcast.show', $video->slug) }}"
                       title="{{ $video->title }}"
                       class="group relative block aspect-video w-[280px] shrink-0 overflow-hidden rounded-3xl bg-[#211f26] sm:w-[362px]">
                        <img src="{{ $video->resolvedThumbnailUrl('maxresdefault') }}"
                             onerror="this.onerror=null;this.src='{{ $video->resolvedThumbnailUrl('hqdefault') }}'"
                             alt="{{ $video->title }}"
                             loading="lazy"
                             class="h-full w-full object-cover transition-transform duration-200 group-hover:scale-105">
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent p-4">
                            <p class="truncate text-sm font-medium text-white">{{ $video->title }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-sm text-[#938f99]">Belum ada data video podcast.</p>
        @endif
    </section>

    {{-- ============ Audio Podcast ============ --}}
    <section>
        <a href="{{ route('audio-podcast') }}" class="mb-5 inline-flex h-7 items-center gap-3 text-[#e6e0e9] transition-colors hover:text-[#d0bcff]">
            <h3 class="text-[22px] leading-7">Audio Podcast</h3>
            <span class="material-symbols-rounded">arrow_forward</span>
        </a>

        @if ($audioPodcasts->isNotEmpty())
            <div class="flex flex-col">
                @foreach ($audioPodcasts as $audio)
                    <div class="flex items-center gap-3 border-b border-[#36343b] pb-3 pt-4 sm:gap-4">
                        {{-- Cover or Placeholder --}}
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#2b2930] text-[#cac4d0] sm:h-20 sm:w-20">
                            @if ($audio->coverImageUrl() !== null)
                                <img src="{{ $audio->coverImageUrl() }}"
                                     alt="{{ $audio->title }}"
                                     loading="lazy"
                                     class="h-full w-full object-cover">
                            @else
                                <span class="material-symbols-rounded !text-[36px]">podcasts</span>
                            @endif
                        </div>

                        {{-- Teks --}}
                        <div class="min-w-0 flex-1">
                            <h4 class="truncate text-base leading-6 text-[#e6e0e9] sm:text-xl sm:leading-7">
                                <a href="{{ route('audio-podcast', ['episode' => $audio->slug]) }}" class="hover:text-[#d0bcff]">
                                    {{ $audio->title }}
                                </a>
                            </h4>
                            @if (! empty($audio->description))
                                <p class="mt-1 truncate text-sm leading-5 tracking-[0.25px] text-[#cac4d0] sm:mt-1.5">
                                    {{ $audio->description }}
                                </p>
                            @endif
                            <p class="mt-0.5 truncate text-xs leading-5 tracking-[0.25px] text-[#938f99] sm:text-sm">
                                {{ $audio->published_at?->translatedFormat('d F Y') ?? 'Segera' }}
                                @if ($audio->duration_seconds > 0)
                                    • {{ $audio->formattedDuration() }}
                                @endif
                            </p>
                        </div>

                        {{-- Tombol Play --}}
                        <a href="{{ route('audio-podcast', ['episode' => $audio->slug]) }}"
                           aria-label="Putar {{ $audio->title }}"
                           class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#d0bcff] text-[#381e72] transition-colors hover:bg-[#dccdff] sm:h-14 sm:w-14">
                            <span class="material-symbols-rounded icon-filled">play_arrow</span>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-[#938f99]">Belum ada episode audio podcast yang diterbitkan.</p>
        @endif
    </section>
@endsection
