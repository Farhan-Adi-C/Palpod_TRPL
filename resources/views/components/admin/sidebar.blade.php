@php
    $navBase = 'flex h-11 w-full items-center overflow-hidden rounded-xl text-sm font-medium tracking-[0.1px] transition-colors';
    $navActive = 'bg-[var(--adm-accent)] text-[var(--adm-on-accent)] font-semibold';
    $navIdle = 'text-[var(--adm-text-muted)] hover:bg-[var(--adm-elevated)] hover:text-[var(--adm-text)]';
    $navPlanned = 'flex h-10 w-full items-center overflow-hidden rounded-xl text-sm text-[var(--adm-text-muted)] opacity-75 cursor-default select-none';
    $iconSlot = 'flex h-11 w-11 shrink-0 items-center justify-center';
    $sectionTitle = 'mb-1.5 h-4 overflow-hidden whitespace-nowrap px-3.5 text-[11px] font-semibold uppercase tracking-wider text-[var(--adm-text-subtle)] transition-opacity duration-200 lg:group-[.sidebar-hidden]/body:opacity-0';
    $labelWrap = 'flex min-w-0 flex-1 items-center justify-between gap-2 pr-3 whitespace-nowrap transition-opacity duration-200 lg:group-[.sidebar-hidden]/body:pointer-events-none lg:group-[.sidebar-hidden]/body:opacity-0';
    $badgeClass = 'rounded-md bg-[var(--adm-elevated)] px-1.5 py-0.5 text-[10px] font-medium text-[var(--adm-text-muted)]';
@endphp

<aside id="admin-sidebar"
       class="custom-scrollbar fixed inset-y-0 left-0 z-50 flex w-[260px] max-w-[85vw] -translate-x-full flex-col overflow-y-auto overflow-x-hidden bg-[var(--adm-canvas)] transition-[width,transform] duration-200 ease-out motion-reduce:transition-none group-[.sidebar-open]/body:translate-x-0 lg:translate-x-0 lg:group-[.sidebar-hidden]/body:w-[76px]">

    {{-- Brand Header & Toggle Sidebar Button --}}
    <div class="flex items-center px-3.5 pt-7">
        <a href="{{ route('admin.dashboard') }}"
           class="flex min-w-0 flex-1 items-center gap-2.5 overflow-hidden pl-2 transition-[opacity,width] duration-200 ease-out lg:group-[.sidebar-hidden]/body:w-0 lg:group-[.sidebar-hidden]/body:flex-none lg:group-[.sidebar-hidden]/body:pl-0 lg:group-[.sidebar-hidden]/body:opacity-0">
            <img src="{{ asset('images/logo/palpod_outline.png') }}" alt="Logo Palpod" class="h-12 w-auto shrink-0 rounded-lg  px-1.5 py-1 dark:bg-transparent dark:p-0">
           
        </a>

        <button type="button"
                data-admin-sidebar-toggle
                aria-label="Toggle sidebar"
                title="Toggle Sidebar"
                class="flex h-11 w-12 shrink-0 items-center justify-center rounded-xl text-[var(--adm-text-muted)] transition-colors hover:bg-[var(--adm-elevated)] hover:text-[var(--adm-text)]">
            <span class="material-symbols-rounded !text-[20px]">grid_layout_side</span>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="mt-6 flex flex-1 flex-col gap-5 px-3.5 pb-6">

        {{-- Section: Utama --}}
        <div>
            <p class="{{ $sectionTitle }}">Menu</p>
            <div class="flex flex-col gap-1">
                <a href="{{ route('admin.dashboard') }}"
                   title="Dashboard"
                   class="{{ $navBase }} {{ request()->routeIs('admin.dashboard') ? $navActive : $navIdle }}">
                    <span class="{{ $iconSlot }}">
                        <span class="material-symbols-rounded !text-[20px]">dashboard</span>
                    </span>
                    <span class="{{ $labelWrap }}">
                        <span>Dashboard</span>
                    </span>
                </a>
            </div>
        </div>

        {{-- Section: Konten Publik --}}
        @can('manage-content')
            <div>
                <p class="{{ $sectionTitle }}">Konten Publik</p>
                <div class="flex flex-col gap-1">
                    <a href="{{ route('admin.podcasts.index') }}"
                       title="Video Podcast"
                       class="{{ $navBase }} {{ request()->routeIs('admin.podcasts.*') ? $navActive : $navIdle }}">
                        <span class="{{ $iconSlot }}">
                            <span class="material-symbols-rounded !text-[20px]">play_circle</span>
                        </span>
                        <span class="{{ $labelWrap }}">
                            <span>Video Podcast</span>
                        </span>
                    </a>
                    <a href="{{ route('admin.audio-podcasts.index') }}"
                       title="Audio Podcast"
                       class="{{ $navBase }} {{ request()->routeIs('admin.audio-podcasts.*') ? $navActive : $navIdle }}">
                        <span class="{{ $iconSlot }}">
                            <span class="material-symbols-rounded !text-[20px]">mic</span>
                        </span>
                        <span class="{{ $labelWrap }}">
                            <span>Audio Podcast</span>
                        </span>
                    </a>
                    <a href="{{ route('admin.comments.index') }}"
                       title="Komentar"
                       class="{{ $navBase }} {{ request()->routeIs('admin.comments.*') ? $navActive : $navIdle }}">
                        <span class="{{ $iconSlot }} relative">
                            <span class="material-symbols-rounded !text-[20px]">chat_bubble</span>
                            @if (($pendingCommentsCount ?? 0) > 0)
                                <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-amber-400 hidden lg:group-[.sidebar-hidden]/body:block"></span>
                            @endif
                        </span>
                        <span class="{{ $labelWrap }}">
                            <span>Komentar</span>
                            @if (($pendingCommentsCount ?? 0) > 0)
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ request()->routeIs('admin.comments.*') ? 'bg-black/15 text-current' : 'bg-amber-500/20 text-amber-700 dark:text-amber-300' }}">
                                    {{ $pendingCommentsCount }}
                                </span>
                            @endif
                        </span>
                    </a>
                </div>
            </div>
        @endcan

        {{-- Section: Produksi & Operasional --}}
        <div>
            <p class="{{ $sectionTitle }}">Operasional</p>
            <div class="flex flex-col gap-1">
                <span class="{{ $navPlanned }}" title="Rencana Podcast (Segera hadir di Fase 3)">
                    <span class="{{ $iconSlot }}">
                        <span class="material-symbols-rounded !text-[20px]">calendar_month</span>
                    </span>
                    <span class="{{ $labelWrap }}">
                        <span>Rencana Podcast</span>
                        <span class="{{ $badgeClass }}">Fase 3</span>
                    </span>
                </span>
                <span class="{{ $navPlanned }}" title="Inventaris Alat (Segera hadir di Fase 3)">
                    <span class="{{ $iconSlot }}">
                        <span class="material-symbols-rounded !text-[20px]">inventory_2</span>
                    </span>
                    <span class="{{ $labelWrap }}">
                        <span>Inventaris Alat</span>
                        <span class="{{ $badgeClass }}">Fase 3</span>
                    </span>
                </span>
                <span class="{{ $navPlanned }}" title="Data Anggota (Segera hadir di Fase 3)">
                    <span class="{{ $iconSlot }}">
                        <span class="material-symbols-rounded !text-[20px]">group</span>
                    </span>
                    <span class="{{ $labelWrap }}">
                        <span>Data Anggota</span>
                        <span class="{{ $badgeClass }}">Fase 3</span>
                    </span>
                </span>
            </div>
        </div>

        {{-- Section: Sistem & Hak Akses --}}
        @can('viewAny', \App\Models\User::class)
            <div>
                <p class="{{ $sectionTitle }}">Sistem</p>
                <div class="flex flex-col gap-1">
                    <a href="{{ route('admin.users.index') }}"
                       title="User & Role Admin"
                       class="{{ $navBase }} {{ request()->routeIs('admin.users.*') ? $navActive : $navIdle }}">
                        <span class="{{ $iconSlot }}">
                            <span class="material-symbols-rounded !text-[20px]">admin_panel_settings</span>
                        </span>
                        <span class="{{ $labelWrap }}">
                            <span>User & Role Admin</span>
                        </span>
                    </a>

                    @can('manage-google-integration')
                        <span class="{{ $navPlanned }}" title="Integrasi Google (Segera hadir di Fase 4)">
                            <span class="{{ $iconSlot }}">
                                <span class="material-symbols-rounded !text-[20px]">settings</span>
                            </span>
                            <span class="{{ $labelWrap }}">
                                <span>Integrasi Google</span>
                                <span class="{{ $badgeClass }}">Fase 4</span>
                            </span>
                        </span>
                    @endcan
                </div>
            </div>
        @endcan
    </nav>

    {{-- Public Site Link --}}
    <div class="border-t border-[var(--adm-border)] px-3.5 py-4">
        <a href="{{ route('home') }}"
           target="_blank"
           rel="noopener noreferrer"
           title="Buka Website Publik"
           class="flex h-11 w-full items-center overflow-hidden rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] text-xs font-medium text-[var(--adm-text-muted)] transition-colors hover:border-[var(--adm-accent)]/50 hover:text-[var(--adm-text)]">
            <span class="flex h-11 w-12 shrink-0 items-center justify-center">
                <span class="material-symbols-rounded text-[var(--adm-accent)] !text-[18px]">open_in_new</span>
            </span>
            <span class="{{ $labelWrap }}">
                <span>Website Publik</span>
            </span>
        </a>
    </div>
</aside>
