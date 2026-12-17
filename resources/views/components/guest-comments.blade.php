@props([
    'commentable',
    'type',
    'comments',
    'compact' => false,
])

<div class="{{ $compact ? 'mt-6' : 'mt-8' }}">
    @if (session('comment_submitted'))
        <div role="status" class="mb-4 flex items-center gap-2.5 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-xs text-emerald-200">
            <span class="material-symbols-rounded icon-filled shrink-0 text-emerald-400 !text-[18px]">check_circle</span>
            <span>{{ session('comment_submitted') }}</span>
        </div>
    @endif

    @if ($errors->has('author_name') || $errors->has('body') || $errors->has('website') || $errors->has('commentable_id'))
        <div role="alert" class="mb-4 rounded-2xl border border-rose-500/35 bg-rose-500/10 px-4 py-3 text-xs text-rose-200">
            {{ $errors->first('author_name') ?: ($errors->first('body') ?: ($errors->first('website') ?: $errors->first('commentable_id'))) }}
        </div>
    @endif

    {{-- Form Kirim Komentar Pengunjung (Tanpa Login) --}}
    <form method="POST" action="{{ route('comments.store') }}" class="space-y-2.5">
        @csrf
        <input type="hidden" name="commentable_type" value="{{ $type }}">
        <input type="hidden" name="commentable_id" value="{{ $commentable->id }}">

        {{-- Honeypot anti-spam --}}
        <div class="sr-only" aria-hidden="true">
            <label for="website-{{ $type }}-{{ $commentable->id }}">Website</label>
            <input id="website-{{ $type }}-{{ $commentable->id }}"
                   type="text"
                   name="website"
                   value=""
                   tabindex="-1"
                   autocomplete="off">
        </div>

        <input type="text"
               name="author_name"
               value="{{ old('author_name') }}"
               required
               minlength="2"
               maxlength="80"
               placeholder="Nama Anda"
               class="h-11 w-full rounded-full bg-[#211f26] px-5 text-sm text-[#e6e0e9] placeholder:text-[#8e8b9e] outline-none ring-1 ring-transparent focus:ring-[#d0bcff]/40">

        <div class="flex items-center gap-2 rounded-3xl bg-[#211f26] py-2 pl-5 pr-2.5 ring-1 ring-transparent focus-within:ring-[#d0bcff]/40">
            <input type="text"
                   name="body"
                   value="{{ old('body') }}"
                   required
                   minlength="3"
                   maxlength="1000"
                   placeholder="Tulis komentar Anda..."
                   class="min-w-0 flex-1 bg-transparent py-1.5 text-sm text-[#e6e0e9] placeholder:text-[#8e8b9e] outline-none">

            <button type="submit"
                    aria-label="Kirim komentar"
                    title="Kirim komentar"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#d0bcff] text-[#381e72] transition-colors hover:bg-[#dccdff]">
                <span class="material-symbols-rounded icon-filled !text-[18px]">send</span>
            </button>
        </div>
    </form>

    {{-- Daftar Komentar yang Sudah Disetujui --}}
    <div class="mt-5 space-y-3">
        @forelse ($comments as $comment)
            <div class="flex items-start gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#211f26] text-[#cac4d0]">
                    <span class="material-symbols-rounded icon-filled !text-[18px]">person</span>
                </div>

                <div class="min-w-0 flex-1 rounded-2xl bg-[#211f26] px-4 py-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-[#d0bcff]">{{ $comment->author_name }}</span>
                        <span class="text-[11px] text-[#938f99]">{{ $comment->created_at?->diffForHumans() }}</span>
                    </div>
                    <p class="mt-1 whitespace-pre-line break-words text-xs leading-relaxed text-[#e6e0e9]">{{ $comment->body }}</p>
                </div>
            </div>
        @empty
            <p class="text-xs text-[#938f99]">
                Belum ada komentar yang tampil. Jadilah yang pertama berkomentar!
            </p>
        @endforelse
    </div>
</div>
