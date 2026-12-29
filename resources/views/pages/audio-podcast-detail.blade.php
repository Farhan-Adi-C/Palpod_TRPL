@extends('layouts.app')

@section('title', 'Palpod - ' . $activeAudio->title)

@section('container_class', 'bg-[#141218]')
@section('main_class', 'pb-2.5')

@section('content')
    <div data-audio-detail-layout
         class="flex min-h-[calc(100vh-1.25rem)] flex-col gap-2.5 md:flex-row">

        {{-- ================= UTAMA (DEFAULT FULLSCREEN): Spotify Player + Daftar Episode ================= --}}
        <section class="flex min-w-0 flex-1 flex-col rounded-[28px] bg-[#0f0d13] px-4 pb-10 pt-5 sm:px-6 lg:px-8">
            {{-- Header Bar --}}
            <div class="mb-6 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('audio-podcast') }}"
                       class="flex h-9 w-9 items-center justify-center rounded-full bg-[#211f26] text-[#cac4d0] transition-colors hover:bg-[#2b2930] hover:text-white"
                       title="Kembali ke Daftar Audio">
                        <span class="material-symbols-rounded !text-[20px]">chevron_left</span>
                    </a>
                    <button type="button"
                            data-sidebar-toggle
                            aria-label="Buka sidebar navigasi"
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#211f26] text-[#cac4d0] transition-colors hover:text-white lg:hidden">
                        <span class="material-symbols-rounded !text-[20px]">grid_layout_side</span>
                    </button>
                </div>

                {{-- Tombol buka sidebar deskripsi khusus mobile (< md) --}}
                <button type="button"
                        data-right-sidebar-open-mobile
                        aria-label="Buka deskripsi episode"
                        class="hidden inline-flex h-9 items-center gap-1 rounded-full bg-[#211f26] px-3.5 text-xs font-medium text-[#cac4d0] transition-colors hover:bg-[#2b2930] hover:text-white md:hidden">
                    <span class="material-symbols-rounded !text-[18px]">chevron_left</span>
                    <span>Deskripsi</span>
                </button>
            </div>

            {{-- Official Spotify Embed Player --}}
            <div class="mx-auto w-full max-w-[820px] rounded-[28px] border border-[#2b2930] bg-[#141218] p-4 sm:p-6">
                <div class="mb-4 min-w-0">
                    <span class="text-xs font-medium uppercase tracking-wider text-[#d0bcff]">
                        {{ $activeAudio->episode_number ? "Episode {$activeAudio->episode_number}" : 'Spotify Podcast' }}
                    </span>
                    <h1 class="mt-1 text-lg font-medium text-white sm:text-2xl">
                        {{ $activeAudio->title }}
                    </h1>
                </div>

                <iframe
                    style="border-radius:16px"
                    src="https://open.spotify.com/embed/episode/{{ $activeAudio->spotify_episode_id }}?utm_source=generator&theme=0"
                    width="100%"
                    height="352"
                    frameBorder="0"
                    allowfullscreen=""
                    allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                    loading="lazy"
                    title="{{ $activeAudio->title }}"></iframe>
            </div>

            {{-- Daftar Episode Audio --}}
            <div class="mx-auto mt-10 w-full max-w-[820px]">
                <div class="mb-5 flex items-center justify-between text-base leading-6">
                    <h2 class="text-[#e6e0e9]">Daftar Episode Audio</h2>
                    <a href="{{ route('new-release') }}" class="text-xs uppercase tracking-widest text-[#d0bcff] transition-colors hover:text-white">
                        Lihat Video
                    </a>
                </div>

                <div class="space-y-3">
                    @foreach ($audioPodcasts as $item)
                        @php
                            $isActive = $item->id === $activeAudio->id;
                        @endphp
                        <a href="{{ route('audio-podcast.show', $item->slug) }}"
                           class="flex items-center justify-between gap-4 rounded-[24px] border p-4 transition-colors {{ $isActive ? 'border-[#d0bcff]/60 bg-[#211f26]' : 'border-[#2b2930] hover:bg-white/5' }}">
                            <div class="flex min-w-0 items-center gap-4">
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#2b2930] text-[#d0bcff]">
                                    @if ($item->coverImageUrl() !== null)
                                        <img src="{{ $item->coverImageUrl() }}" alt="{{ $item->title }}" class="h-full w-full object-cover">
                                    @else
                                        <span class="material-symbols-rounded {{ $isActive ? 'icon-filled' : '' }}">
                                            {{ $isActive ? 'graphic_eq' : 'podcasts' }}
                                        </span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium {{ $isActive ? 'text-[#d0bcff]' : 'text-[#e6e0e9]' }}">
                                        {{ $item->title }}
                                    </p>
                                    <p class="mt-0.5 truncate text-xs text-[#938f99]">
                                        {{ $item->published_at?->translatedFormat('d M Y') ?? '-' }}
                                        @if ($item->duration_seconds > 0)
                                            • {{ $item->formattedDuration() }}
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <span class="material-symbols-rounded shrink-0 {{ $isActive ? 'icon-filled text-[#d0bcff]' : 'text-[#cac4d0]' }}">
                                {{ $isActive ? 'equalizer' : 'play_circle' }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ================= SPOTIFY-STYLE COLLAPSED RIGHT RAIL (Panah < untuk membuka deskripsi) ================= --}}
        <button type="button"
                data-right-sidebar-rail
                aria-label="Buka sidebar deskripsi"
                title="Buka Deskripsi Episode"
                class="hidden w-10 shrink-0 cursor-pointer flex-col items-center justify-center rounded-[28px] bg-[#0f0d13] text-[#938f99] transition-colors hover:bg-[#1d1b22] hover:text-[#e6e0e9]">
            <span class="material-symbols-rounded !text-[24px]">chevron_left</span>
        </button>

        {{-- ================= KANAN (EXPANDABLE, DEFAULT TERBUKA): Detail Episode & Komentar ================= --}}
        <aside data-right-sidebar
               class="w-full shrink-0 rounded-[28px] bg-[#0f0d13] p-5 md:w-[340px] lg:w-[400px] lg:p-6">
            {{-- Topbar Sidebar Kanan: Tombol tutup di atas bagian kiri (icon only) --}}
            <div class="mb-5 flex items-center justify-start">
                <button type="button"
                        data-right-sidebar-hide
                        aria-label="Tutup sidebar deskripsi"
                        title="Tutup Sidebar"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-[#211f26] text-[#cac4d0] transition-colors hover:bg-[#2b2930] hover:text-white">
                    <span class="material-symbols-rounded !text-[20px]">right_panel_close</span>
                </button>
            </div>

            {{-- Cover / Linked YouTube Thumbnail --}}
            @if ($activeAudio->coverImageUrl() !== null)
                <div class="aspect-video w-full overflow-hidden rounded-2xl bg-[#211f26]">
                    <img src="{{ $activeAudio->coverImageUrl() }}" alt="{{ $activeAudio->title }}" class="h-full w-full object-cover">
                </div>
            @elseif ($activeAudio->podcast !== null)
                <div class="relative aspect-video w-full overflow-hidden rounded-2xl bg-black">
                    <img src="{{ $activeAudio->podcast->resolvedThumbnailUrl('hqdefault') }}"
                         alt="{{ $activeAudio->podcast->title }}"
                         class="h-full w-full object-cover">
                    <a href="{{ route('podcast.show', $activeAudio->podcast->slug) }}"
                       title="Tonton Versi Video"
                       class="absolute inset-0 m-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#d0bcff]/90 text-[#381e72] transition-transform hover:scale-110">
                        <span class="material-symbols-rounded icon-filled">play_arrow</span>
                    </a>
                </div>
            @endif

            {{-- Chips --}}
            <div class="mt-5 flex flex-wrap items-center gap-2">
                @if ($activeAudio->published_at !== null)
                    <span class="flex h-8 items-center gap-2 rounded-lg bg-[#211f26] px-3 text-xs font-medium text-[#e6e0e9]">
                        <span class="material-symbols-rounded text-[#d0bcff] !text-[15px]">calendar_today</span>
                        {{ $activeAudio->published_at->translatedFormat('d F Y') }}
                    </span>
                @endif
                @if ($activeAudio->duration_seconds > 0)
                    <span class="flex h-8 items-center gap-2 rounded-lg bg-[#211f26] px-3 text-xs font-medium text-[#e6e0e9]">
                        <span class="material-symbols-rounded text-[#d0bcff] !text-[15px]">alarm</span>
                        {{ $activeAudio->formattedDuration() }}
                    </span>
                @endif
            </div>

            {{-- Judul & Deskripsi --}}
            <h2 class="mt-3 text-xl font-medium leading-7 text-white">{{ $activeAudio->title }}</h2>
            @if (! empty($activeAudio->description))
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[#cac4d0]">
                    {{ $activeAudio->description }}
                </p>
            @endif

            @if ($activeAudio->podcast !== null)
                <a href="{{ route('podcast.show', $activeAudio->podcast->slug) }}"
                   class="mt-4 inline-flex h-10 items-center gap-2 rounded-full border border-[#36343b] bg-[#211f26] px-4 text-xs font-medium text-[#d0bcff] transition-colors hover:border-[#d0bcff]/40">
                    <span class="material-symbols-rounded !text-[18px]">play_circle</span>
                    <span>Tonton Video YouTube</span>
                </a>
            @endif

            {{-- Komentar Pengunjung --}}
            <div class="mt-6 border-t border-[#2b2930] pt-5">
                <h3 class="text-sm font-medium text-white">Komentar ({{ $comments->count() }})</h3>
                <x-guest-comments :commentable="$activeAudio" type="audio_podcast" :comments="$comments" :compact="true" />
            </div>
        </aside>
    </div>

    <script>
        (function () {
            var railBtn = document.querySelector('[data-right-sidebar-rail]');
            var mobileOpenBtn = document.querySelector('[data-right-sidebar-open-mobile]');
            var hideBtn = document.querySelector('[data-right-sidebar-hide]');
            var rightSidebar = document.querySelector('[data-right-sidebar]');

            if (!rightSidebar || !railBtn || !hideBtn) {
                return;
            }

            function setSidebarOpen(isOpen) {
                rightSidebar.classList.toggle('hidden', !isOpen);

                if (isOpen) {
                    railBtn.classList.remove('md:flex');
                    railBtn.classList.add('hidden');
                } else {
                    railBtn.classList.add('hidden', 'md:flex');
                }

                if (mobileOpenBtn) {
                    mobileOpenBtn.classList.toggle('hidden', isOpen);
                }
            }

            railBtn.addEventListener('click', function () {
                setSidebarOpen(true);
            });

            if (mobileOpenBtn) {
                mobileOpenBtn.addEventListener('click', function () {
                    setSidebarOpen(true);
                });
            }

            hideBtn.addEventListener('click', function () {
                setSidebarOpen(false);
            });
        })();
    </script>
@endsection
