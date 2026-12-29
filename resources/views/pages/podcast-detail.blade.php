@extends('layouts.app')

@section('title', 'Palpod - ' . $podcast->title)

{{-- Custom Topbar sesuai desain detail page --}}
@section('topbar')
    <header class="sticky top-0 z-30 flex items-center justify-between bg-[#141218] px-4 py-4 sm:px-6 sm:py-5">
        {{-- Sisi Kiri: Tombol Back & Toggle Sidebar Mobile --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('new-release') }}"
               class="flex h-9 w-9 items-center justify-center rounded-full bg-[#211f26] text-[#cac4d0] transition-colors hover:text-white"
               title="Kembali">
                <span class="material-symbols-rounded !text-[20px]">chevron_left</span>
            </a>
            <button type="button" data-sidebar-toggle aria-label="Buka sidebar" aria-controls="sidebar"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-[#cac4d0] transition-colors hover:bg-white/[0.08] hover:text-white lg:hidden">
                <span class="material-symbols-rounded !text-[20px]">grid_layout_side</span>
            </button>
        </div>
    </header>
@endsection

@section('content')
    <div class="mx-auto max-w-[960px] pb-12">
        {{-- ============ Interactive YouTube Embed Player ============ --}}
        <div class="overflow-hidden rounded-[28px] bg-[#1e1b24] shadow-2xl">
            <div class="aspect-video w-full bg-black">
                <iframe
                    src="https://www.youtube-nocookie.com/embed/{{ $podcast->youtube_id }}"
                    title="{{ $podcast->title }}"
                    class="h-full w-full"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen></iframe>
            </div>
        </div>

        {{-- ============ Detail Informasi Podcast ============ --}}
        <div class="mt-6">
            {{-- Chips Episode, Tanggal & Durasi --}}
            <div class="flex flex-wrap items-center gap-2">
                @if ($podcast->episode_number !== null)
                    <span class="flex h-7 items-center rounded-lg bg-[#d0bcff]/15 px-3 text-xs font-semibold text-[#d0bcff]">
                        Episode {{ $podcast->episode_number }}
                    </span>
                @endif
                @if ($podcast->published_at !== null)
                    <span class="flex h-7 items-center gap-2 rounded-lg bg-[#211f26] px-3 text-xs font-medium tracking-[0.1px] text-[#e6e0e9]">
                        <span class="material-symbols-rounded text-[#cac4d0] !text-[14px]">calendar_today</span>
                        {{ $podcast->published_at->translatedFormat('d F Y') }}
                    </span>
                @endif
                @if ($podcast->duration_seconds > 0)
                    <span class="flex h-7 items-center gap-2 rounded-lg bg-[#211f26] px-3 text-xs font-medium tracking-[0.1px] text-[#e6e0e9]">
                        <span class="material-symbols-rounded text-[#cac4d0] !text-[14px]">schedule</span>
                        {{ $podcast->formattedDuration() }}
                    </span>
                @endif
            </div>

            {{-- Judul & Subjudul --}}
            <h1 class="mt-3 text-2xl font-medium tracking-tight text-white sm:text-3xl">
                {{ $podcast->title }}
            </h1>
            @if (! empty($podcast->subtitle))
                <p class="mt-1 text-sm font-medium text-[#d0bcff]">{{ $podcast->subtitle }}</p>
            @endif

            {{-- Deskripsi --}}
            @if (! empty($podcast->description))
                <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-[#cac4d0]">
                    {{ $podcast->description }}
                </div>
            @endif

            {{-- Link Audio Terkait --}}
            @if ($relatedAudio !== null)
                <div class="mt-5 border-b border-[#2b2930] pb-5">
                    <a href="{{ route('audio-podcast.show', $relatedAudio->slug) }}"
                       class="inline-flex h-10 items-center gap-2 rounded-full bg-[#211f26] px-4 text-xs font-medium text-[#d0bcff] transition-colors hover:bg-[#2b2930]">
                        <span class="material-symbols-rounded !text-[18px]">mic</span>
                        <span>Dengarkan Versi Audio (Spotify)</span>
                    </a>
                </div>
            @else
                <div class="mt-5 border-b border-[#2b2930]"></div>
            @endif
        </div>

        {{-- ============ Kolom Komentar Pengunjung ============ --}}
        <section class="mt-6">
            <h2 class="text-base font-medium text-white">Komentar ({{ $comments->count() }})</h2>
            <x-guest-comments :commentable="$podcast" type="podcast" :comments="$comments" />
        </section>
    </div>
@endsection
