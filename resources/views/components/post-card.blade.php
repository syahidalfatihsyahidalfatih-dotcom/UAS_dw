@props(['post', 'headingTag' => 'h3'])

<article class="flex flex-col h-full bg-surface-container-lowest border border-outline-variant rounded-card overflow-hidden shadow-sm">
    <img
        src="{{ $post['cover_url'] }}"
        alt="{{ $post['cover_alt'] }}"
        loading="lazy"
        class="w-full h-44 md:h-48 object-cover"
    >
    <div class="flex flex-col flex-1 justify-between p-gutter-md md:p-gutter-lg gap-gutter-md">
        <div class="flex flex-col gap-gutter-sm">
            <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ $post['published_label'] }}</span>
            <{{ $headingTag }} class="font-title text-title-lg text-navy-deep text-balance break-words">
                {{ $post['title'] }}
            </{{ $headingTag }}>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">
                {{ $post['excerpt'] }}
            </p>
        </div>
        <a
            href="{{ route('posts.show', $post['slug']) }}"
            class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-navy-deep hover:text-gold transition-colors duration-[120ms] w-fit"
        >
            <span>Baca selengkapnya</span>
            <span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">arrow_forward</span>
        </a>
    </div>
</article>
