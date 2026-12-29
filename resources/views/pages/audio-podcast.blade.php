@extends('layouts.app')

@section('title', 'Palpod - Audio Podcast')

@section('topbar')
    <header class="sticky top-0 z-30 flex items-center gap-3 bg-[#0f0d13]/95 px-4 py-4 backdrop-blur sm:px-6 sm:py-5 lg:hidden">
        <button type="button"
                data-sidebar-toggle
                aria-label="Buka sidebar"
                aria-controls="sidebar"
                title="Buka Sidebar"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-[#cac4d0] transition-colors hover:bg-white/[0.08] hover:text-white">
            <span class="material-symbols-rounded !text-[20px]">grid_layout_side</span>
        </button>
        <span class="text-sm font-medium text-[#e6e0e9]">Audio Podcast</span>
    </header>
@endsection

@section('content')
    @if ($audioPodcasts->isEmpty())
        <div class="flex min-h-[calc(100vh-5rem)] items-center justify-center px-4">
            <div class="max-w-md rounded-[28px] border border-[#2b2930] bg-[#141218] p-8 text-center">
                <span class="material-symbols-rounded text-[#d0bcff] !text-[40px]">mic</span>
                <h1 class="mt-3 text-xl font-medium text-white">Belum ada Audio Podcast</h1>
                <p class="mt-2 text-xs leading-relaxed text-[#cac4d0]">
                    Episode audio Spotify yang diterbitkan melalui Dashboard Admin akan tampil dan dapat diputar langsung di sini.
                </p>
            </div>
        </div>
    @else
        <div class="mx-auto max-w-[1100px] pb-10 pt-2 sm:pt-6">
            {{-- Header --}}
            <div class="mb-6 flex items-end justify-between gap-4 px-2 sm:mb-8 sm:px-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Listen all episode Now!
                    </h1>
                </div>
                <span class="shrink-0 text-xs font-medium text-[#938f99]">
                    {{ $audioPodcasts->count() }} Episode
                </span>
            </div>

            {{-- Episode List --}}
            <div class="flex flex-col">
                @foreach ($audioPodcasts as $item)
                    <a href="{{ route('audio-podcast.show', $item->slug) }}"
                       class="group relative flex items-center gap-4 border-b border-[#36343b] px-3 py-4 transition-all duration-150 hover:rounded-2xl hover:border-transparent hover:bg-[#1d1b22] sm:gap-5 sm:px-5 sm:py-5">
                        {{-- Square Cover / Palpod Logo Placeholder --}}
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#2b2930] bg-[#141218] sm:h-24 sm:w-24">
                            @if ($item->coverImageUrl() !== null)
                                <img src="{{ $item->coverImageUrl() }}"
                                     alt="{{ $item->title }}"
                                     loading="lazy"
                                     class="h-full w-full object-cover transition-transform duration-200 group-hover:scale-105">
                            @else
                                <img src="{{ asset('images/logo/logo_palpod.png') }}"
                                     alt="Palpod"
                                     loading="lazy"
                                     class="h-8 w-auto object-contain opacity-90 sm:h-9">
                            @endif
                        </div>

                        {{-- Episode Info --}}
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-[#938f99]">
                                Episode {{ $item->episode_number ?? $loop->iteration }}
                            </p>
                            <h2 class="mt-0.5 line-clamp-2 text-base font-semibold leading-snug text-[#e6e0e9] transition-colors group-hover:text-white sm:text-lg">
                                {{ $item->title }}
                            </h2>
                            @if (! empty($item->description))
                                <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-[#cac4d0] sm:text-sm">
                                    {{ $item->description }}
                                </p>
                            @endif
                            <p class="mt-2 text-xs text-[#938f99]">
                                {{ $item->published_at?->translatedFormat('d M Y') ?? 'Segera' }}
                                @if ($item->duration_seconds > 0)
                                    • {{ $item->formattedDuration() }}
                                @endif
                            </p>
                        </div>

                        {{-- Circular Play Button (Palpod Theme Primary Accent) --}}
                        <span aria-hidden="true"
                              class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#d0bcff] text-[#381e72] shadow-md transition-transform duration-150 group-hover:scale-105 group-hover:bg-[#dccdff] sm:h-12 sm:w-12">
                            <span class="material-symbols-rounded icon-filled !text-[24px]">play_arrow</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
@endsection
