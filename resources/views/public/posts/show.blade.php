<x-layouts.public :title="$title" :meta-description="$metaDescription">
    <div class="max-w-[1280px] mx-auto px-gutter-md md:px-page-margin py-gutter-xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg md:gap-gutter-xl">
            <!-- Konten Artikel -->
            <article class="lg:col-span-8 flex flex-col gap-gutter-lg min-w-0">
                <a
                    href="{{ route('posts.index') }}"
                    class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-navy-deep hover:text-gold transition-colors duration-[120ms] w-fit"
                >
                    <span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Berita</span>
                </a>

                <header class="flex flex-col gap-gutter-md">
                    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-navy-deep text-balance break-words">
                        {{ $post['title'] }}
                    </h1>
                    <div class="flex flex-wrap items-center gap-x-gutter-lg gap-y-gutter-xs font-body text-body-sm text-on-surface-variant border-y border-outline-variant py-gutter-sm">
                        <span class="inline-flex items-center gap-gutter-xs tabular-nums">
                            <span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">calendar_today</span>
                            {{ $post['published_label'] }}
                        </span>
                        <span class="inline-flex items-center gap-gutter-xs">
                            <span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">person</span>
                            Oleh: {{ $post['author'] }}
                        </span>
                    </div>
                </header>

                <figure class="flex flex-col gap-gutter-sm">
                    <img
                        src="{{ $post['cover_url'] }}"
                        alt="{{ $post['cover_alt'] }}"
                        class="w-full h-56 md:h-80 object-cover rounded-card border border-outline-variant"
                    >
                    @if (! empty($post['cover_caption']))
                        <figcaption class="font-body text-body-sm text-on-surface-variant">
                            {{ $post['cover_caption'] }}
                        </figcaption>
                    @endif
                </figure>

                <div class="flex flex-col gap-gutter-md max-w-prose font-body text-body-md md:text-body-lg text-on-surface text-pretty break-words">
                    @foreach ($post['body'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </article>

            <!-- Sidebar Berita Lainnya -->
            <aside class="lg:col-span-4 flex flex-col gap-gutter-md min-w-0">
                <div class="bg-surface-container-low border border-outline-variant rounded-card p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs border-b border-outline-variant pb-gutter-sm">
                        <h2 class="font-headline text-headline-sm text-navy-deep">Berita Lainnya</h2>
                        <div class="w-10 h-1 bg-gold rounded-full"></div>
                    </div>
                    <ul class="flex flex-col">
                        @foreach ($otherPosts as $otherPost)
                            <li class="border-b border-outline-variant last:border-b-0 pb-gutter-md last:pb-0 mb-gutter-md last:mb-0">
                                <a href="{{ route('posts.show', $otherPost['slug']) }}" class="flex flex-col gap-gutter-xs group">
                                    <span class="font-label text-label-sm text-on-surface-variant tabular-nums">{{ $otherPost['published_label'] }}</span>
                                    <span class="font-title text-title-md text-navy-deep group-hover:text-gold transition-colors duration-[120ms] break-words">
                                        {{ $otherPost['title'] }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.public>
