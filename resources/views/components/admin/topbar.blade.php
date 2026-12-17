@props([
    'heading' => 'Dashboard',
    'subheading' => '',
])

@php
    /** @var \App\Models\User|null $authUser */
    $authUser = auth()->user();
    $initials = $authUser !== null
        ? collect(explode(' ', trim($authUser->name)))
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('')
        : 'A';
@endphp

<header class="sticky top-0 z-30 flex items-center justify-between gap-4 border-b border-[var(--adm-border)] bg-[var(--adm-panel)]/95 px-4 py-3.5 backdrop-blur sm:px-6 lg:px-8">
    <div class="flex min-w-0 items-center gap-3">
        {{-- Tombol buka sidebar khusus mobile --}}
        <button type="button"
                data-admin-sidebar-toggle
                aria-label="Buka sidebar"
                title="Buka Sidebar"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-[var(--adm-text-muted)] transition-colors hover:text-[var(--adm-text)] lg:hidden">
            <span class="material-symbols-rounded !text-[20px]">grid_layout_side</span>
        </button>

        <div class="min-w-0">
            <h1 class="truncate text-lg font-semibold tracking-tight text-[var(--adm-text)] sm:text-xl">{{ $heading }}</h1>
            @if ($subheading !== '')
                <p class="truncate text-xs text-[var(--adm-text-muted)]">{{ $subheading }}</p>
            @endif
        </div>
    </div>

    @if ($authUser !== null)
        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
            {{-- Dark / Light Mode Toggle --}}
            <button type="button"
                    data-theme-toggle
                    aria-label="Ganti tema tampilan"
                    title="Ganti Mode Gelap / Terang"
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-[var(--adm-border)] bg-[var(--adm-card)] text-[var(--adm-text-muted)] transition-colors hover:border-[var(--adm-accent)]/50 hover:text-[var(--adm-text)]">
                <span data-theme-icon class="material-symbols-rounded !text-[19px]">light_mode</span>
            </button>

            {{-- Unified User Profile + Logout Dropdown --}}
            <div class="relative" data-user-menu>
                <button type="button"
                        data-user-menu-toggle
                        aria-haspopup="true"
                        aria-expanded="false"
                        class="flex h-10 items-center gap-2.5 rounded-full border border-[var(--adm-border)] bg-[var(--adm-card)] py-1 pl-1.5 pr-3 transition-colors hover:border-[var(--adm-accent)]/50">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[var(--adm-accent)] text-xs font-semibold text-[var(--adm-on-accent)]">
                        {{ $initials }}
                    </span>
                    <span class="hidden text-left sm:block">
                        <span class="block max-w-[140px] truncate text-xs font-semibold leading-tight text-[var(--adm-text)]">
                            {{ $authUser->name }}
                        </span>
                        <span class="block text-[10px] leading-tight text-[var(--adm-text-muted)]">
                            {{ $authUser->role->label() }}
                        </span>
                    </span>
                    <span class="material-symbols-rounded text-[var(--adm-text-muted)] !text-[18px]">expand_more</span>
                </button>

                {{-- Dropdown Menu --}}
                <div data-user-menu-dropdown
                     class="absolute right-0 mt-2 hidden w-60 rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-panel)] p-2 shadow-xl">
                    <div class="border-b border-[var(--adm-border)] px-3 py-2.5">
                        <p class="truncate text-sm font-semibold text-[var(--adm-text)]">{{ $authUser->name }}</p>
                        <p class="truncate text-xs text-[var(--adm-text-muted)]">{{ $authUser->email }}</p>
                        <span class="mt-1.5 inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium {{ $authUser->role->badgeClass() }}">
                            {{ $authUser->role->label() }}
                        </span>
                    </div>

                    <div class="pt-1.5">
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit"
                                    class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-xs font-medium text-rose-600 transition-colors hover:bg-rose-500/10 dark:text-rose-300">
                                <span class="material-symbols-rounded !text-[18px]">logout</span>
                                <span>Keluar dari Dashboard</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</header>
