@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => 'home'],
        ['label' => 'Berita', 'route' => 'posts.index', 'active' => 'posts.*'],
        ['label' => 'Pengumuman', 'route' => 'announcements.index', 'active' => 'announcements.*'],
        ['label' => 'Visi & Misi', 'route' => 'vision-mission', 'active' => 'vision-mission'],
        ['label' => 'Program Studi', 'route' => 'study-programs.index', 'active' => 'study-programs.*'],
        ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => 'facilities.*'],
        ['label' => 'Pelatihan Bahari', 'route' => 'courses.index', 'active' => 'courses.*'],
        ['label' => 'Jadwal Kapal Latih', 'route' => 'schedules.index', 'active' => 'schedules.*'],
    ];
@endphp

<header
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    class="bg-navy-deep text-on-navy-deep border-b border-navy-royal sticky top-0 z-30"
>
    <div class="max-w-[1280px] mx-auto px-gutter-md md:px-page-margin h-16 md:h-20 flex items-center justify-between gap-gutter-md lg:gap-gutter-lg">
        <!-- Logogram UMN -->
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm shrink-0 rounded-button focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold">
            <span class="w-9 h-9 md:w-10 md:h-10 rounded-button bg-navy-royal border border-gold flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="5" r="2"></circle>
                    <line x1="12" y1="7" x2="12" y2="21"></line>
                    <path d="M5 12H2a10 10 0 0 0 20 0h-3"></path>
                    <line x1="8" y1="10" x2="16" y2="10"></line>
                </svg>
            </span>
            <span class="flex flex-col">
                <span class="font-headline text-title-md text-on-navy-deep tracking-tight">UMN</span>
                <span class="font-body text-label-sm text-on-primary-container">
                    <span class="xl:hidden">Maritim Nusantara</span>
                    <span class="hidden xl:inline">Universitas Maritim Nusantara</span>
                </span>
            </span>
        </a>

        <!-- Menu Navigasi Desktop -->
        <nav aria-label="Navigasi utama" class="hidden xl:flex items-center gap-gutter-md">
            @foreach ($navItems as $item)
                @php $isActive = request()->routeIs($item['active']); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    @if ($isActive) aria-current="page" @endif
                    class="px-gutter-sm py-2 font-label text-label-md whitespace-nowrap transition-colors duration-[120ms] {{ $isActive ? 'text-gold border-b-2 border-gold' : 'text-on-navy-deep hover:text-gold' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <!-- Tombol Menu Mobile -->
        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open ? 'true' : 'false'"
            aria-controls="mobile-menu-panel"
            :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
            aria-label="Buka menu navigasi"
            class="xl:hidden inline-flex items-center justify-center w-11 h-11 rounded-button border border-gold bg-navy-royal text-on-navy-royal hover:bg-navy-deep transition-colors duration-[120ms] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold"
        >
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
        </button>
    </div>

    <!-- Drawer Navigasi Mobile (Alpine.js) -->
    <nav
        id="mobile-menu-panel"
        aria-label="Navigasi mobile"
        x-show="open"
        x-cloak
        x-transition.opacity.duration.220ms
        class="xl:hidden bg-navy-royal border-t border-navy-deep px-gutter-md py-gutter-md flex flex-col gap-gutter-xs"
    >
        @foreach ($navItems as $item)
            @php $isActive = request()->routeIs($item['active']); @endphp
            <a
                href="{{ route($item['route']) }}"
                @if ($isActive) aria-current="page" @endif
                class="px-gutter-sm py-3 rounded-button font-label text-label-lg transition-colors duration-[120ms] {{ $isActive ? 'text-gold bg-navy-deep' : 'text-on-navy-royal hover:text-gold' }}"
            >
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>
</header>
