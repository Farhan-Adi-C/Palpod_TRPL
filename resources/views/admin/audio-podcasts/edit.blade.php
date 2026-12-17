@extends('layouts.admin')

@section('title', 'Edit Audio Podcast')
@section('heading', 'Edit Audio Podcast')
@section('subheading', 'Perbarui informasi episode Spotify dan tautan video')

@section('content')
    <div class="mx-auto max-w-3xl pt-2">
        <form method="POST"
              action="{{ route('admin.audio-podcasts.update', $audioPodcast) }}"
              enctype="multipart/form-data"
              class="rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)] p-6 sm:p-8">
            @csrf
            @method('PUT')

            @include('admin.audio-podcasts._form', ['audioPodcast' => $audioPodcast])

            <div class="mt-7 flex items-center justify-end gap-3 border-t border-[var(--adm-border)] pt-5">
                <a href="{{ route('admin.audio-podcasts.index') }}"
                   class="inline-flex h-11 items-center rounded-full border border-[var(--adm-border)] bg-[var(--adm-elevated)] px-5 text-xs font-medium text-[var(--adm-text)] transition-colors hover:opacity-90">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex h-11 items-center rounded-full bg-[var(--adm-accent)] px-6 text-xs font-semibold text-[var(--adm-on-accent)] transition-colors hover:bg-[var(--adm-accent-hover)]">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
