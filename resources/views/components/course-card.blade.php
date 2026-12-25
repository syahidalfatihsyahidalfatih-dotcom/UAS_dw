@props(['course', 'headingTag' => 'h2'])

<article class="flex flex-col h-full bg-surface-container-lowest border border-outline-variant rounded-card overflow-hidden shadow-sm">
    <img
        src="{{ $course['image_url'] }}"
        alt="{{ $course['image_alt'] }}"
        loading="lazy"
        class="w-full h-44 md:h-48 object-cover"
    >
    <div class="flex flex-col flex-1 justify-between p-gutter-md md:p-gutter-lg gap-gutter-md">
        <div class="flex flex-col gap-gutter-sm">
            <span class="inline-flex items-center w-fit px-gutter-sm py-gutter-xs rounded-full bg-gold-container text-on-gold-container font-label text-label-sm tabular-nums">
                {{ $course['duration_days'] }} hari
            </span>
            <{{ $headingTag }} class="font-title text-title-lg text-navy-deep text-balance break-words">
                {{ $course['name'] }}
            </{{ $headingTag }}>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">
                {{ $course['summary'] }}
            </p>
        </div>
        <a
            href="{{ route('courses.show', $course['slug']) }}"
            class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-navy-deep hover:text-gold transition-colors duration-[120ms] w-fit"
        >
            <span>Lihat detail pelatihan</span>
            <span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">arrow_forward</span>
        </a>
    </div>
</article>
