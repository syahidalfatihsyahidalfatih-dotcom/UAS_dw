@props(['paginator', 'ariaLabel' => 'Paginasi'])

@if ($paginator->hasPages())
    <nav aria-label="{{ $ariaLabel }}" class="flex flex-wrap items-center justify-center gap-gutter-xs md:gap-gutter-sm pt-gutter-sm md:pt-gutter-md">
        {{-- Sebelumnya --}}
        @if ($paginator->onFirstPage())
            <span class="inline-flex items-center justify-center px-gutter-sm md:px-gutter-md h-10 rounded-button border border-outline-variant bg-surface text-on-surface-variant opacity-50 font-label text-label-md cursor-not-allowed">
                Sebelumnya
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center px-gutter-sm md:px-gutter-md h-10 rounded-button border border-outline-variant bg-surface text-navy-deep hover:bg-surface-container-low transition-colors duration-[120ms] font-label text-label-md">
                Sebelumnya
            </a>
        @endif

        {{-- Nomor halaman --}}
        @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
            @if ($page === $paginator->currentPage())
                <span aria-current="page" class="inline-flex items-center justify-center w-10 h-10 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-md tabular-nums">
                    {{ $page }}
                </span>
            @else
                <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="inline-flex items-center justify-center w-10 h-10 rounded-button border border-outline-variant bg-surface text-navy-deep hover:bg-surface-container-low transition-colors duration-[120ms] font-label text-label-md tabular-nums">
                    {{ $page }}
                </a>
            @endif
        @endforeach

        {{-- Berikutnya --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center px-gutter-sm md:px-gutter-md h-10 rounded-button border border-outline-variant bg-surface text-navy-deep hover:bg-surface-container-low transition-colors duration-[120ms] font-label text-label-md">
                Berikutnya
            </a>
        @else
            <span class="inline-flex items-center justify-center px-gutter-sm md:px-gutter-md h-10 rounded-button border border-outline-variant bg-surface text-on-surface-variant opacity-50 font-label text-label-md cursor-not-allowed">
                Berikutnya
            </span>
        @endif
    </nav>
@endif
