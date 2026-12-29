{{-- Sidebar Component --}}
@php
    $navBase = 'flex h-12 w-full items-center overflow-hidden rounded-xl text-sm font-medium tracking-[0.1px] transition-colors lg:group-[.sidebar-hidden]/body:mx-auto lg:group-[.sidebar-hidden]/body:w-12 lg:group-[.sidebar-hidden]/body:shrink-0 lg:group-[.sidebar-hidden]/body:justify-center';
    $navActive = 'bg-[#3d3a4a] text-[#e6e0e9]';
    $navIdle = 'text-[#cac4d0] hover:bg-white/[0.08] hover:text-[#e6e0e9]';
    $iconSlot = 'flex h-12 w-12 shrink-0 items-center justify-center';
    $labelWrap = 'min-w-0 flex-1 truncate pr-4 whitespace-nowrap transition-opacity duration-200 lg:group-[.sidebar-hidden]/body:pointer-events-none lg:group-[.sidebar-hidden]/body:opacity-0 lg:group-[.sidebar-hidden]/body:w-0 lg:group-[.sidebar-hidden]/body:flex-none lg:group-[.sidebar-hidden]/body:pr-0';
@endphp

<aside id="sidebar"
       class="custom-scrollbar fixed inset-y-0 left-0 z-50 flex w-[230px] max-w-[85vw] -translate-x-full flex-col overflow-y-auto overflow-x-hidden bg-[#141218] transition-[width,transform] duration-200 ease-out motion-reduce:transition-none group-[.sidebar-open]/body:translate-x-0 lg:translate-x-0 lg:group-[.sidebar-hidden]/body:w-[76px] lg:group-[.sidebar-hidden]/body:[scrollbar-width:none] lg:group-[.sidebar-hidden]/body:[scrollbar-gutter:auto] lg:group-[.sidebar-hidden]/body:[&::-webkit-scrollbar]:hidden">

    {{-- Brand Header & Toggle Sidebar Button --}}
    <div class="flex items-center px-3.5 pt-7">
        <a href="{{ route('home') }}"
           draggable="false"
           class="flex min-w-0 flex-1 items-center overflow-hidden pl-2 transition-[opacity,width] duration-200 ease-out lg:group-[.sidebar-hidden]/body:w-0 lg:group-[.sidebar-hidden]/body:flex-none lg:group-[.sidebar-hidden]/body:pl-0 lg:group-[.sidebar-hidden]/body:opacity-0">
            <img id="logo_palpod" src="{{ asset('images/logo/logo_palpod.png') }}" alt="Logo Palpod" class="h-10 w-auto shrink-0">
        </a>

        <button type="button"
                data-sidebar-toggle
                aria-label="Toggle sidebar"
                aria-controls="sidebar"
                title="Toggle Sidebar"
                class="flex h-11 w-12 shrink-0 items-center justify-center rounded-xl text-[#cac4d0] transition-colors hover:bg-white/[0.08] hover:text-[#e6e0e9]">
            <span class="material-symbols-rounded !text-[20px]">grid_layout_side</span>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="mt-6 flex flex-1 flex-col gap-1.5 px-3.5 pb-6">
        {{-- Home --}}
        <a href="{{ route('home') }}"
           title="Home"
           class="{{ $navBase }} {{ request()->routeIs('home') ? $navActive : $navIdle }}">
            <span class="{{ $iconSlot }}">
                <span class="material-symbols-rounded icon-filled !text-[20px]">weekend</span>
            </span>
            <span class="{{ $labelWrap }}">Home</span>
        </a>

        {{-- New Release --}}
        <a href="{{ route('new-release') }}"
           title="New Release"
           class="{{ $navBase }} {{ request()->routeIs('new-release') || request()->routeIs('podcast.*') ? $navActive : $navIdle }}">
            <span class="{{ $iconSlot }}">
                <span class="material-symbols-rounded icon-filled !text-[20px]">rocket_launch</span>
            </span>
            <span class="{{ $labelWrap }}">New Release</span>
        </a>

        {{-- Audio Podcast --}}
        <a href="{{ route('audio-podcast') }}"
           title="Audio Podcast"
           class="{{ $navBase }} {{ request()->routeIs('audio-podcast*') ? $navActive : $navIdle }}">
            <span class="{{ $iconSlot }}">
                <span class="material-symbols-rounded icon-filled !text-[20px]">mic</span>
            </span>
            <span class="{{ $labelWrap }}">Audio Podcast</span>
        </a>
    </nav>

    <script>
        var logo = document.getElementById('logo_palpod');
        if (logo) {
            logo.ondragstart = function () { return false; };
        }
    </script>
</aside>