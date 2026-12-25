@props(['announcement', 'mode' => 'home'])

@if ($mode === 'list')
    <article class="bg-surface-container-lowest border border-outline-variant rounded-card p-gutter-md md:p-gutter-lg shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-gutter-md md:gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs max-w-3xl">
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ $announcement['published_label'] }}</span>
                @if ($announcement['priority'] === 'penting')
                    <x-badge-status status="penting" />
                @endif
            </div>
            <h2 class="font-title text-title-md md:text-title-lg text-navy-deep text-balance break-words">
                {{ $announcement['title'] }}
            </h2>
            <p class="font-body text-body-sm md:text-body-md text-on-surface-variant text-pretty">
                {{ $announcement['excerpt'] }}
            </p>
        </div>
        <a
            href="{{ route('announcements.show', $announcement['slug']) }}"
            class="shrink-0 inline-flex items-center gap-gutter-xs font-label text-label-lg text-navy-deep hover:text-gold transition-colors duration-[120ms] w-fit"
        >
            <span>Detail</span>
            <span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">arrow_forward</span>
        </a>
    </article>
@else
    <article class="flex flex-col h-full justify-between bg-surface-container-lowest border border-outline-variant rounded-card p-gutter-md md:p-gutter-lg gap-gutter-sm md:gap-gutter-md shadow-sm">
        <header class="flex flex-col gap-gutter-sm">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ $announcement['published_label'] }}</span>
                @if ($announcement['priority'] === 'penting')
                    <x-badge-status status="penting" />
                @endif
            </div>
            <h3 class="font-title text-title-md md:text-title-lg text-navy-deep text-balance break-words">
                {{ $announcement['title'] }}
            </h3>
        </header>
        <p class="font-body text-body-sm md:text-body-md text-on-surface-variant text-pretty">
            {{ $announcement['excerpt'] }}
        </p>
        <footer class="pt-gutter-sm border-t border-outline-variant">
            <a
                href="{{ route('announcements.show', $announcement['slug']) }}"
                class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-navy-deep hover:text-gold transition-colors duration-[120ms]"
            >
                <span>Baca pengumuman</span>
                <span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">arrow_forward</span>
            </a>
        </footer>
    </article>
@endif
