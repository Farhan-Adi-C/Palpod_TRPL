{{-- Topbar Component untuk New Release (search bar tanpa hamburger di desktop) --}}
<header class="sticky top-0 z-30 bg-[#0f0d13] px-4 py-4 sm:px-6 sm:py-6">
    <form method="GET"
          action="{{ route('new-release') }}"
          class="flex h-12 w-full items-center gap-4 rounded-full bg-[#2b2930] px-4 sm:w-[360px] sm:px-5">
        <button type="button" data-sidebar-toggle aria-label="Toggle menu" aria-controls="sidebar"
                class="shrink-0 text-[#cac4d0] transition-colors hover:text-white lg:hidden">
            <span class="material-symbols-rounded block">menu</span>
        </button>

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
