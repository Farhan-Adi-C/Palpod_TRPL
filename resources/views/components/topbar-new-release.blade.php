{{-- Topbar Component untuk New Release (search bar tanpa tombol toggle sidebar di dalamnya) --}}
<header class="sticky top-0 z-30 flex items-center gap-3 bg-[#0f0d13] px-4 py-4 sm:px-6 sm:py-6">
    {{-- Tombol buka sidebar khusus mobile --}}
    <button type="button"
            data-sidebar-toggle
            aria-label="Buka sidebar"
            aria-controls="sidebar"
            title="Buka Sidebar"
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-[#cac4d0] transition-colors hover:bg-white/[0.08] hover:text-white lg:hidden">
        <span class="material-symbols-rounded !text-[20px]">grid_layout_side</span>
    </button>

    <form method="GET"
          action="{{ route('new-release') }}"
          class="flex h-12 w-full items-center gap-4 rounded-full bg-[#2b2930] px-5 sm:w-[360px]">

        {{-- Search Input --}}
        <input type="text"
               name="q"
               value="{{ request('q') }}"
               placeholder="Cari episode podcast..."
               aria-label="Cari episode podcast"
               class="min-w-0 flex-1 bg-transparent text-base tracking-[0.5px] text-[#e6e0e9] outline-none placeholder:text-[#cac4d0]">

        {{-- Search Submit --}}
        <button type="submit" aria-label="Search" class="shrink-0 text-[#cac4d0] transition-colors hover:text-white">
            <span class="material-symbols-rounded block">search</span>
        </button>
    </form>
</header>
