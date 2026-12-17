{{-- Sidebar Component --}}
<aside id="sidebar"
       class="custom-scrollbar fixed inset-y-0 left-0 z-50 w-[230px] max-w-[85vw] -translate-x-full overflow-y-auto bg-[#141218] transition-transform duration-200 motion-reduce:transition-none group-[.sidebar-open]/body:translate-x-0 lg:translate-x-0 lg:group-[.sidebar-hidden]/body:-translate-x-full">

    <div class="px-[43px] pt-8">
        <a href="{{ route('home') }}" class="block text-[32px] font-bold leading-10 tracking-tight text-white" draggable="false">
            <img id="logo_palpod" src="{{ asset('images/logo/logo_palpod.png') }}" alt="Logo Palpod">
        </a>
    </div>

    {{-- Navigation --}}
    <nav class="mt-6 flex flex-col gap-1 px-5 pb-6">
        @php
            $navBase = 'flex h-14 w-full items-center gap-2 rounded-full px-4 text-sm font-medium tracking-[0.1px] transition-colors';
            $navActive = 'bg-[#3d3a4a] text-[#e6e0e9]';
            $navIdle = 'text-[#cac4d0] hover:bg-white/[0.08] hover:text-[#e6e0e9]';
        @endphp

        {{-- Home --}}
        <a href="{{ route('home') }}" class="{{ $navBase }} {{ request()->routeIs('home') ? $navActive : $navIdle }}">
            <span class="material-symbols-rounded icon-filled shrink-0">weekend</span>
            Home
        </a>

        {{-- New Release --}}
        <a href="{{ route('new-release') }}" class="{{ $navBase }} {{ request()->routeIs('new-release') || request()->routeIs('podcast.*') ? $navActive : $navIdle }}">
            <span class="material-symbols-rounded icon-filled shrink-0">rocket_launch</span>
            New Release
        </a>

        {{-- Audio Podcast --}}
        <a href="{{ route('audio-podcast') }}" class="{{ $navBase }} {{ request()->routeIs('audio-podcast') ? $navActive : $navIdle }}">
            <span class="material-symbols-rounded icon-filled shrink-0">mic</span>
            Audio Podcast
        </a>
    </nav>

    <script>
        document.getElementById('logo_palpod').ondragstart = function () { return false; };
    </script>
</aside>
