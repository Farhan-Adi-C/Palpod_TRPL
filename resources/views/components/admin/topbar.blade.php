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

    $dummyNotifications = [
        [
            'icon' => 'chat_bubble',
            'title' => 'Komentar baru menunggu moderasi',
            'message' => 'Raka mengomentari episode "Palpod is Back!": "Pembahasannya seru banget!"',
            'time' => '5 menit lalu',
            'unread' => true,
        ],
        [
            'icon' => 'chat_bubble',
            'title' => 'Komentar baru di Audio Podcast',
            'message' => 'Nadia mengomentari episode audio #14: "Suaranya jernih di Spotify!"',
            'time' => '32 menit lalu',
            'unread' => true,
        ],
        [
            'icon' => 'calendar_month',
            'title' => 'Pengingat jadwal rekaman',
            'message' => 'Rencana podcast minggu ini dijadwalkan besok pukul 14:00 WIB.',
            'time' => '2 jam lalu',
            'unread' => true,
        ],
        [
            'icon' => 'play_circle',
            'title' => 'Video Podcast diterbitkan',
            'message' => 'Episode terbaru berhasil dipublikasikan ke halaman utama.',
            'time' => 'Kemarin',
            'unread' => false,
        ],
    ];
    $unreadNotificationCount = collect($dummyNotifications)->where('unread', true)->count();
@endphp

<header class="sticky top-0 z-30 flex items-center justify-between gap-4 border-b border-[var(--adm-border)] bg-[var(--adm-panel)]/95 px-4 py-3.5 backdrop-blur sm:px-6 lg:px-8">
    <div class="flex min-w-0 items-center gap-3">
        {{-- Tombol buka sidebar khusus mobile --}}
        <button type="button"
                data-admin-sidebar-toggle
                aria-label="Buka sidebar"
                title="Buka Sidebar"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-[var(--adm-text-muted)] transition-colors hover:bg-[var(--adm-elevated)] hover:text-[var(--adm-text)] lg:hidden">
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
        <div class="flex shrink-0 items-center gap-2 sm:gap-2.5">
            {{-- Dark / Light Mode Toggle --}}
            <button type="button"
                    data-theme-toggle
                    aria-label="Ganti tema tampilan"
                    title="Ganti Mode Gelap / Terang"
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-[var(--adm-border)] bg-[var(--adm-card)] text-[var(--adm-text-muted)] transition-colors hover:border-[var(--adm-accent)]/50 hover:bg-[var(--adm-elevated)] hover:text-[var(--adm-text)]">
                <span data-theme-icon class="material-symbols-rounded !text-[19px]">light_mode</span>
            </button>

            {{-- Notification Button --}}
            <button type="button"
                    data-notification-toggle
                    aria-label="Buka notifikasi ({{ $unreadNotificationCount }} aktif)"
                    title="Notifikasi"
                    class="relative flex h-10 w-10 items-center justify-center rounded-full border border-[var(--adm-border)] bg-[var(--adm-card)] text-[var(--adm-text-muted)] transition-colors hover:border-[var(--adm-accent)]/50 hover:bg-[var(--adm-elevated)] hover:text-[var(--adm-text)]">
                <span class="material-symbols-rounded !text-[19px]">notifications</span>
                @if ($unreadNotificationCount > 0)
                    <span class="absolute -right-0.5 -top-0.5 flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-[var(--adm-accent)] px-1 text-[10px] font-bold leading-none text-[var(--adm-on-accent)]">
                        {{ $unreadNotificationCount }}
                    </span>
                @endif
            </button>

            {{-- Unified User Profile + Logout Dropdown (Borderless) --}}
            <div class="relative" data-user-menu>
                <button type="button"
                        data-user-menu-toggle
                        aria-haspopup="true"
                        aria-expanded="false"
                        class="flex h-10 items-center gap-2.5 rounded-full py-1 pl-1.5 pr-2.5 transition-colors hover:bg-[var(--adm-elevated)]">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[var(--adm-accent)] text-xs font-semibold text-[var(--adm-on-accent)]">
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

{{-- Right-Side Notification Drawer / Modal --}}
@if ($authUser !== null)
    <div data-notification-backdrop
         class="pointer-events-none fixed inset-0 z-50 bg-black/50 opacity-0 transition-opacity duration-200"></div>

    <aside data-notification-drawer
           aria-label="Panel Notifikasi"
           aria-hidden="true"
           class="fixed inset-y-0 right-0 z-50 flex w-full max-w-sm translate-x-full flex-col border-l border-[var(--adm-border)] bg-[var(--adm-panel)] shadow-2xl transition-transform duration-200 ease-out">
        <div class="flex items-center justify-between border-b border-[var(--adm-border)] px-5 py-4">
            <div class="flex items-center gap-2.5">
                <h2 class="text-base font-semibold text-[var(--adm-text)]">Notifikasi</h2>
                @if ($unreadNotificationCount > 0)
                    <span class="rounded-full bg-[var(--adm-accent-soft)] px-2 py-0.5 text-[11px] font-semibold text-[var(--adm-accent)]">
                        {{ $unreadNotificationCount }} aktif
                    </span>
                @endif
            </div>

            <button type="button"
                    data-notification-close
                    aria-label="Tutup panel notifikasi"
                    class="flex h-8 w-8 items-center justify-center rounded-full text-[var(--adm-text-muted)] transition-colors hover:bg-[var(--adm-elevated)] hover:text-[var(--adm-text)]">
                <span class="material-symbols-rounded !text-[18px]">close</span>
            </button>
        </div>

        <div class="custom-scrollbar flex-1 space-y-2.5 overflow-y-auto p-4">
            @foreach ($dummyNotifications as $notif)
                <div class="flex items-start gap-3 rounded-2xl border p-3.5 transition-colors {{ $notif['unread'] ? 'border-[var(--adm-accent)]/35 bg-[var(--adm-card)]' : 'border-[var(--adm-border)] bg-[var(--adm-panel)] opacity-80' }}">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[var(--adm-elevated)] text-[var(--adm-accent)]">
                        <span class="material-symbols-rounded !text-[18px]">{{ $notif['icon'] }}</span>
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-2">
                            <p class="text-xs font-semibold text-[var(--adm-text)]">{{ $notif['title'] }}</p>
                            @if ($notif['unread'])
                                <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-[var(--adm-accent)]" title="Belum dibaca"></span>
                            @endif
                        </div>
                        <p class="mt-1 text-xs leading-relaxed text-[var(--adm-text-muted)]">{{ $notif['message'] }}</p>
                        <p class="mt-1.5 text-[11px] text-[var(--adm-text-subtle)]">{{ $notif['time'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="border-t border-[var(--adm-border)] px-5 py-3 text-center text-[11px] text-[var(--adm-text-subtle)]">
            Data notifikasi contoh (integrasi realtime menyusul)
        </div>
    </aside>
@endif
