@extends('layouts.admin')

@section('title', 'Tambah Video Podcast')
@section('heading', 'Tambah Video Podcast')
@section('subheading', 'Tambahkan episode YouTube baru ke katalog Palpod')

@section('content')
    <div class="mx-auto max-w-3xl pt-2">
        <form method="POST"
              action="{{ route('admin.podcasts.store') }}"
              class="rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)] p-6 sm:p-8">
            @csrf

            @include('admin.podcasts._form')

            <div class="mt-7 flex items-center justify-end gap-3 border-t border-[var(--adm-border)] pt-5">
                <a href="{{ route('admin.podcasts.index') }}"
                   class="inline-flex h-11 items-center rounded-full border border-[var(--adm-border)] bg-[var(--adm-elevated)] px-5 text-xs font-medium text-[var(--adm-text)] transition-colors hover:opacity-90">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex h-11 items-center rounded-full bg-[var(--adm-accent)] px-6 text-xs font-semibold text-[var(--adm-on-accent)] transition-colors hover:bg-[var(--adm-accent-hover)]">
                    Simpan Video Podcast
                </button>
            </div>
        </form>
    </div>
@endsection
