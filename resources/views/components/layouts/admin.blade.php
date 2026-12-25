@props(['title' => 'Panel Admin — Universitas Maritim Nusantara'])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-container-low text-on-surface font-body antialiased min-h-screen overflow-x-hidden" x-data="{ sidebarOpen: false }">
    {{-- Lapisan gelap sidebar mobile --}}
    <div
        x-show="sidebarOpen"
        x-cloak
        x-on:click="sidebarOpen = false"
        class="fixed inset-0 z-30 bg-navy-deep/60 md:hidden"
        aria-hidden="true"
    ></div>

    {{-- Sidebar navigasi --}}
    <aside
        x-cloak
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-40 w-72 max-w-[85vw] bg-navy-deep text-on-navy-deep flex flex-col transition-transform duration-200 md:translate-x-0 md:w-64"
        aria-label="Navigasi panel admin"
    >
        <div class="px-5 py-5 border-b border-white/10 flex items-center gap-3">
            <span class="material-symbols-outlined text-gold text-[28px]" aria-hidden="true">sailing</span>
            <div class="min-w-0">
                <p class="font-headline text-title-md leading-tight truncate">Admin UMN</p>
                <p class="font-body text-body-sm text-on-primary-container">Portal Maritim</p>
            </div>
        </div>

        @php
            $role = auth()->user()?->role;
            $navItems = [
                ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Dasbor', 'icon' => 'dashboard', 'roles' => ['admin', 'editor']],
                ['route' => 'admin.posts.index', 'pattern' => 'admin.posts.*', 'label' => 'Berita', 'icon' => 'newspaper', 'roles' => ['admin', 'editor']],
                ['route' => 'admin.announcements.index', 'pattern' => 'admin.announcements.*', 'label' => 'Pengumuman', 'icon' => 'campaign', 'roles' => ['admin', 'editor']],
                ['route' => 'admin.study-programs.index', 'pattern' => 'admin.study-programs.*', 'label' => 'Program Studi', 'icon' => 'school', 'roles' => ['admin']],
                ['route' => 'admin.facilities.index', 'pattern' => 'admin.facilities.*', 'label' => 'Fasilitas', 'icon' => 'apartment', 'roles' => ['admin']],
                ['route' => 'admin.maritime-courses.index', 'pattern' => 'admin.maritime-courses.*', 'label' => 'Pelatihan Bahari', 'icon' => 'seakeeping', 'roles' => ['admin']],
                ['route' => 'admin.training-ship-schedules.index', 'pattern' => 'admin.training-ship-schedules.*', 'label' => 'Jadwal Kapal Latih', 'icon' => 'calendar_month', 'roles' => ['admin']],
                ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'label' => 'Pengguna', 'icon' => 'group', 'roles' => ['admin']],
                ['route' => 'admin.settings.edit', 'pattern' => 'admin.settings.*', 'label' => 'Pengaturan Situs', 'icon' => 'settings', 'roles' => ['admin']],
            ];
        @endphp

        <nav class="flex-1 overflow-y-auto px-3 py-4 flex flex-col gap-1">
            @foreach ($navItems as $item)
                @if (in_array($role, $item['roles'], true))
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-button font-label text-label-lg transition-colors duration-[120ms] {{ request()->routeIs($item['pattern']) ? 'bg-gold text-on-gold' : 'text-on-navy-deep hover:bg-white/10' }}"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                        <span class="truncate">{{ $item['label'] }}</span>
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="border-t border-white/10 p-4 flex flex-col gap-3">
            <div class="min-w-0">
                <p class="font-title text-title-md truncate">{{ auth()->user()->name }}</p>
                <p class="font-body text-body-sm text-on-primary-container truncate">{{ auth()->user()->email }}</p>
                <span class="inline-block mt-1 px-2 py-0.5 rounded-full bg-white/10 text-label-sm font-label uppercase tracking-wide">
                    {{ auth()->user()->role }}
                </span>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-button border border-white/20 text-on-navy-deep font-label text-label-lg hover:bg-white/10 transition-colors duration-[120ms]"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten utama --}}
    <div class="md:pl-64 min-h-screen flex flex-col">
        <header class="sticky top-0 z-20 bg-surface border-b border-outline-variant">
            <div class="px-4 md:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        x-on:click="sidebarOpen = true"
                        class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-button border border-outline-variant text-navy-deep"
                        aria-label="Buka menu navigasi"
                    >
                        <span class="material-symbols-outlined" aria-hidden="true">menu</span>
                    </button>
                    <p class="font-headline text-title-lg text-navy-deep truncate">{{ $title }}</p>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        rel="noopener"
                        class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-button border border-outline-variant font-label text-label-md text-navy-deep hover:bg-surface-container-low transition-colors duration-[120ms]"
                    >
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                        Lihat Situs
                    </a>
                    <span class="hidden sm:inline-flex items-center justify-center w-9 h-9 rounded-full bg-navy-deep text-on-navy-deep font-label text-label-md" aria-hidden="true">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                </div>
            </div>
        </header>

        <main class="flex-1 px-4 md:px-8 py-6 md:py-8 w-full max-w-[1280px]">
            @if (session('success'))
                <div class="mb-5 rounded-panel border border-green-300 bg-green-50 text-green-900 px-4 py-3 font-body text-body-md" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-panel border border-red-300 bg-red-50 text-red-900 px-4 py-3 font-body text-body-md" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
