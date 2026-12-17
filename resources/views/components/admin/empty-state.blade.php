@props([
    'title' => 'Belum ada data',
    'description' => 'Data yang Anda tambahkan akan tampil di sini.',
])

<div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-[var(--adm-border)] bg-[var(--adm-card)]/60 px-6 py-12 text-center">
    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[var(--adm-elevated)] text-[var(--adm-accent)]">
        <span class="material-symbols-rounded !text-[24px]">inbox</span>
    </div>
    <h3 class="mt-4 text-base font-medium text-[var(--adm-text)]">{{ $title }}</h3>
    <p class="mt-1 max-w-md text-xs text-[var(--adm-text-muted)]">{{ $description }}</p>

    @if (! $slot->isEmpty())
        <div class="mt-5">
            {{ $slot }}
        </div>
    @endif
</div>
