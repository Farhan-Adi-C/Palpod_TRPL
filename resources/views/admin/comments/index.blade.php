@extends('layouts.admin')

@section('title', 'Moderasi Komentar')
@section('heading', 'Moderasi Komentar')
@section('subheading', 'Tinjau komentar pengunjung sebelum ditampilkan di halaman publik')

@section('content')
    <div class="space-y-5 pt-2">

        {{-- Status Tabs & Search --}}
        <div class="flex flex-col justify-between gap-3 rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)] p-4 lg:flex-row lg:items-center">
            <div class="flex flex-wrap items-center gap-1.5">
                @php
                    $tabs = [
                        'pending' => ['label' => 'Menunggu', 'count' => $counts['pending']],
                        'approved' => ['label' => 'Disetujui', 'count' => $counts['approved']],
                        'rejected' => ['label' => 'Ditolak', 'count' => $counts['rejected']],
                        'all' => ['label' => 'Semua', 'count' => $counts['pending'] + $counts['approved'] + $counts['rejected']],
                    ];
                @endphp
                @foreach ($tabs as $key => $tab)
                    <a href="{{ route('admin.comments.index', array_filter(['status' => $key, 'q' => $search])) }}"
                       class="inline-flex h-9 items-center gap-2 rounded-full px-4 text-xs font-medium transition-colors {{ $activeStatus === $key ? 'bg-[var(--adm-accent)] text-[var(--adm-on-accent)] font-semibold' : 'border border-[var(--adm-border)] bg-[var(--adm-panel)] text-[var(--adm-text-muted)] hover:text-[var(--adm-text)]' }}">
                        <span>{{ $tab['label'] }}</span>
                        <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ $activeStatus === $key ? 'bg-black/15' : 'bg-[var(--adm-elevated)]' }}">
                            {{ $tab['count'] }}
                        </span>
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.comments.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="status" value="{{ $activeStatus }}">
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari nama atau isi komentar..."
                       class="h-10 w-full min-w-[200px] rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-xs text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">
                <button type="submit"
                        class="h-10 shrink-0 rounded-xl bg-[var(--adm-elevated)] px-4 text-xs font-medium text-[var(--adm-text)] hover:opacity-90">
                    Cari
                </button>
            </form>
        </div>

        {{-- Comments Table --}}
        @if ($comments->isEmpty())
            <x-admin.empty-state
                title="Tidak ada komentar pada filter ini"
                description="Komentar baru dari pengunjung di halaman Video Podcast atau Audio Podcast akan masuk ke antrean ini."
            />
        @else
            <div class="overflow-hidden rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)]">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-[var(--adm-border)] bg-[var(--adm-panel)]/70 text-xs uppercase tracking-wider text-[var(--adm-text-subtle)]">
                            <tr>
                                <th class="px-5 py-3.5 font-medium">Pengomentar</th>
                                <th class="px-5 py-3.5 font-medium">Episode</th>
                                <th class="px-5 py-3.5 font-medium">Komentar</th>
                                <th class="px-5 py-3.5 font-medium">Status</th>
                                <th class="px-5 py-3.5 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--adm-border)]/70">
                            @foreach ($comments as $comment)
                                <tr class="transition-colors hover:bg-[var(--adm-elevated)]/40">
                                    <td class="px-5 py-4 align-top">
                                        <p class="font-medium text-[var(--adm-text)]">{{ $comment->author_name }}</p>
                                        <p class="mt-0.5 text-[11px] text-[var(--adm-text-subtle)]">
                                            {{ $comment->created_at?->format('d M Y, H:i') }}
                                        </p>
                                    </td>
                                    <td class="px-5 py-4 align-top text-xs">
                                        @if ($comment->commentable !== null)
                                            <span class="inline-block rounded bg-[var(--adm-elevated)] px-1.5 py-0.5 text-[10px] font-medium text-[var(--adm-accent)]">
                                                {{ $comment->commentable instanceof \App\Models\Podcast ? 'Video' : 'Audio' }}
                                            </span>
                                            <p class="mt-1 max-w-[180px] truncate font-medium text-[var(--adm-text)]">
                                                {{ $comment->commentable->title }}
                                            </p>
                                        @else
                                            <span class="text-[var(--adm-text-subtle)]">Episode dihapus</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 align-top">
                                        <p class="max-w-md whitespace-pre-line text-xs leading-relaxed text-[var(--adm-text)]">
                                            {{ $comment->body }}
                                        </p>
                                    </td>
                                    <td class="px-5 py-4 align-top">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $comment->status->badgeClass() }}">
                                            {{ $comment->status->label() }}
                                        </span>
                                        @if ($comment->moderator !== null)
                                            <p class="mt-1 text-[10px] text-[var(--adm-text-subtle)]">
                                                oleh {{ $comment->moderator->name }}
                                            </p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 align-top text-right">
                                        <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                            @if ($comment->status !== \App\Enums\CommentStatus::Approved)
                                                <form method="POST" action="{{ route('admin.comments.approve', $comment) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="inline-flex h-8 items-center gap-1 rounded-full bg-emerald-600 px-3 text-xs font-medium text-white transition-colors hover:bg-emerald-500">
                                                        <span class="material-symbols-rounded !text-[15px]">check</span>
                                                        <span>Setujui</span>
                                                    </button>
                                                </form>
                                            @endif

                                            @if ($comment->status !== \App\Enums\CommentStatus::Rejected)
                                                <form method="POST" action="{{ route('admin.comments.reject', $comment) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="inline-flex h-8 items-center gap-1 rounded-full border border-[var(--adm-border)] bg-[var(--adm-elevated)] px-3 text-xs font-medium text-[var(--adm-text)] transition-colors hover:opacity-90">
                                                        <span class="material-symbols-rounded !text-[15px]">close</span>
                                                        <span>Tolak</span>
                                                    </button>
                                                </form>
                                            @endif

                                            <button type="button"
                                                    data-confirm-delete
                                                    data-delete-action="{{ route('admin.comments.destroy', $comment) }}"
                                                    data-delete-label="komentar dari {{ $comment->author_name }}"
                                                    class="inline-flex h-8 items-center rounded-full border border-rose-500/30 bg-rose-500/10 px-3 text-xs font-medium text-rose-600 transition-colors hover:bg-rose-500/20 dark:text-rose-300">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($comments->hasPages())
                    <div class="border-t border-[var(--adm-border)] px-5 py-3.5">
                        {{ $comments->links() }}
                    </div>
                @endif
            </div>
        @endif

    </div>
@endsection
