<x-layouts.public :title="$title" :meta-description="$metaDescription">
    <!-- Hero Institusi -->
    <section class="relative bg-navy-deep text-on-navy-deep overflow-hidden">
        <!-- Ornamen garis gelombang dan siluet kapal -->
        <svg class="absolute bottom-0 left-0 w-full h-32 text-gold opacity-15 pointer-events-none" viewBox="0 0 1366 128" fill="none" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 96 C 240 60, 480 124, 720 88 C 960 52, 1180 112, 1366 76" stroke="currentColor" stroke-width="1.5"></path>
            <path d="M0 114 C 300 84, 560 128, 860 100 C 1100 78, 1240 118, 1366 96" stroke="currentColor" stroke-width="1"></path>
            <path d="M1080 78 L1115 78 L1128 64 L1185 64 L1196 78 L1220 78 L1206 90 L1092 90 Z" stroke="currentColor" stroke-width="1.25"></path>
            <line x1="1152" y1="44" x2="1152" y2="64" stroke="currentColor" stroke-width="1.25"></line>
        </svg>

        <div class="relative max-w-[1280px] mx-auto px-gutter-md md:px-page-margin py-gutter-xl md:py-section">
            <div class="max-w-3xl flex flex-col gap-gutter-md md:gap-gutter-lg">
                <div class="w-16 h-1 bg-gold rounded-full"></div>
                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-navy-deep text-balance break-words">
                    {{ $settings['hero_title'] }}
                </h1>
                <p class="font-body text-body-md md:text-body-lg text-on-primary-container max-w-prose text-pretty">
                    {{ $settings['hero_subtitle'] }}
                </p>
                <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-gutter-sm md:gap-gutter-md pt-gutter-xs md:pt-gutter-sm">
                    <a
                        href="{{ route('study-programs.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-button bg-gold text-on-gold font-label text-label-lg hover:bg-gold-bright transition-colors duration-[120ms] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold text-center"
                    >
                        Jelajahi Program Studi
                    </a>
                    <a
                        href="{{ route('courses.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-button border-2 border-gold bg-navy-royal text-on-navy-deep font-label text-label-lg hover:bg-navy-deep transition-colors duration-[120ms] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold text-center"
                    >
                        Pelatihan Bahari
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Sambutan Rektor -->
    <section class="bg-surface-container-low border-b border-outline-variant py-gutter-xl md:py-section">
        <div class="max-w-[1280px] mx-auto px-gutter-md md:px-page-margin">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-panel p-gutter-lg md:p-gutter-xl shadow-sm grid grid-cols-1 md:grid-cols-12 gap-gutter-lg md:gap-gutter-xl items-center">
                <div class="md:col-span-3 flex justify-center">
                    <div class="w-36 h-36 md:w-44 md:h-44 rounded-full p-1 border-2 border-gold bg-surface-container-lowest overflow-hidden shrink-0">
                        <img
                            src="{{ $settings['rector_photo_url'] }}"
                            alt="{{ $settings['rector_photo_alt'] }}"
                            width="176"
                            height="176"
                            class="w-full h-full object-cover rounded-full"
                        >
                    </div>
                </div>
                <div class="md:col-span-9 flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-lg text-gold" aria-hidden="true">format_quote</span>
                        <h2 class="font-headline text-headline-sm text-navy-deep">Sambutan Rektor</h2>
                    </div>
                    <blockquote class="font-body text-body-md md:text-body-lg text-on-surface max-w-prose text-pretty">
                        {{ $settings['rector_welcome'] }}
                    </blockquote>
                    <div class="pt-gutter-xs flex flex-col gap-gutter-xs">
                        <p class="font-title text-title-md text-navy-deep">{{ $settings['rector_name'] }}</p>
                        <p class="font-body text-body-sm text-on-surface-variant">{{ $settings['rector_title'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita Terbaru -->
    <section class="bg-surface py-gutter-xl md:py-section">
        <div class="max-w-[1280px] mx-auto px-gutter-md md:px-page-margin flex flex-col gap-gutter-lg md:gap-gutter-xl">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-navy-deep">Berita Terbaru</h2>
                    <div class="w-12 h-1 bg-gold rounded-full"></div>
                </div>
                <a
                    href="{{ route('posts.index') }}"
                    class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-navy-deep hover:text-gold transition-colors duration-[120ms] w-fit"
                >
                    <span>Lihat semua berita</span>
                    <span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($latestPosts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- Pengumuman Terbaru -->
    <section class="bg-surface-container-low border-t border-outline-variant py-gutter-xl md:py-section">
        <div class="max-w-[1280px] mx-auto px-gutter-md md:px-page-margin flex flex-col gap-gutter-lg md:gap-gutter-xl">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-navy-deep">Pengumuman Terbaru</h2>
                    <div class="w-12 h-1 bg-gold rounded-full"></div>
                </div>
                <a
                    href="{{ route('announcements.index') }}"
                    class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-navy-deep hover:text-gold transition-colors duration-[120ms] w-fit"
                >
                    <span>Lihat semua pengumuman</span>
                    <span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($latestAnnouncements as $announcement)
                    <x-announcement-card :announcement="$announcement" mode="home" />
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
