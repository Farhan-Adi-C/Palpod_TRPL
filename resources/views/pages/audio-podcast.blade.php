@extends('layouts.app')

@section('title', 'Palpod - Audio Podcast')

@section('container_class', 'bg-[#141218]')
@section('main_class', 'pb-2.5')

@section('content')
    @if ($activeAudio === null)
        <div class="flex min-h-[calc(100vh-3rem)] items-center justify-center px-6">
            <div class="max-w-md rounded-[28px] border border-[#2b2930] bg-[#0f0d13] p-8 text-center">
                <span class="material-symbols-rounded text-[#d0bcff] !text-[40px]">mic</span>
                <h1 class="mt-3 text-xl font-medium text-white">Belum ada Audio Podcast</h1>
                <p class="mt-2 text-xs leading-relaxed text-[#cac4d0]">
                    Episode audio Spotify yang diterbitkan melalui Dashboard Admin akan tampil dan dapat diputar langsung di sini.
                </p>
            </div>
        </div>
    @else
        {{-- Grid 2 kolom (kiri fleksibel, kanan tetap) --}}
        <div class="grid min-h-[calc(100vh-1.25rem)] grid-cols-1 gap-2.5 md:grid-cols-[minmax(0,1fr)_340px] lg:grid-cols-[minmax(0,1fr)_410px]">

            {{-- ================= KIRI: Official Spotify Embed Player + Daftar Episode ================= --}}
            <section class="flex min-w-0 flex-col gap-10 px-4 pb-10 pt-8 sm:px-6 lg:px-8">

                {{-- Official Spotify Embed Player --}}
                <div class="mx-auto w-full max-w-[720px] rounded-[28px] border border-[#2b2930] bg-[#0f0d13] p-4 sm:p-6">
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <span class="text-xs font-medium uppercase tracking-wider text-[#d0bcff]">
                                {{ $activeAudio->episode_number ? "Episode {$activeAudio->episode_number}" : 'Spotify Podcast' }}
                            </span>
                            <h1 class="mt-1 truncate text-lg font-medium text-white sm:text-xl">
                                {{ $activeAudio->title }}
                            </h1>
                        </div>
                        <button type="button" data-sidebar-toggle aria-label="Toggle menu"
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#211f26] text-[#cac4d0] hover:text-white lg:hidden">
                            <span class="material-symbols-rounded !text-[20px]">menu</span>
                        </button>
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
                <div class="mx-auto w-full max-w-[720px]">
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
                            <a href="{{ route('audio-podcast', ['episode' => $item->slug]) }}"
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

            {{-- ================= KANAN: Detail Episode & Komentar ================= --}}
            <aside class="rounded-[28px] bg-[#0f0d13] p-5 lg:p-6">
                {{-- Topbar mini toggle --}}
                <div class="mb-6 flex items-center justify-end gap-2.5">
                    <button type="button"
                            data-copy-audio-share
                            data-share-url="{{ route('audio-podcast', ['episode' => $activeAudio->slug]) }}"
                            title="Bagikan Link Episode"
                            class="flex h-9 items-center gap-1.5 rounded-full bg-[#d0bcff] px-3.5 text-xs font-semibold text-[#381e72] transition-colors hover:bg-[#dccdff]">
                        <span class="material-symbols-rounded icon-filled !text-[16px]">share</span>
                        <span data-copy-audio-label>Bagikan</span>
                    </button>
                    <button type="button"
                            data-sidebar-toggle
                            title="Toggle Layout"
                            class="flex h-9 w-9 items-center justify-center rounded-full bg-[#211f26] text-[#cac4d0] transition-colors hover:text-white">
                        <span class="material-symbols-rounded !text-[18px]">view_sidebar</span>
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
                var btn = document.querySelector('[data-copy-audio-share]');
                if (!btn) {
                    return;
                }
                var label = btn.querySelector('[data-copy-audio-label]');
                btn.addEventListener('click', function () {
                    var url = btn.getAttribute('data-share-url') || window.location.href;
                    if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                        navigator.clipboard.writeText(url).then(function () {
                            if (label) {
                                label.textContent = 'Disalin!';
                                setTimeout(function () { label.textContent = 'Bagikan'; }, 2000);
                            }
                        });
                    }
                });
            })();
        </script>
    @endif
@endsection
