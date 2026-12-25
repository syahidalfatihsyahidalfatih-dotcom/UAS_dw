<x-layouts.public :title="$title" :meta-description="$metaDescription">
    <div class="max-w-[1280px] mx-auto px-gutter-md md:px-page-margin py-gutter-xl flex flex-col gap-gutter-lg md:gap-gutter-xl">
        <x-page-header
            title="Berita Kampus"
            description="Informasi terkini seputar kegiatan akademik, ekspedisi riset kelautan, dan prestasi sivitas Universitas Maritim Nusantara."
        />

        @if ($posts->isEmpty())
            <div class="bg-surface-container-low border border-dashed border-outline-variant rounded-card p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">newspaper</span>
                <p class="font-title text-title-md text-navy-deep">Belum ada berita yang diterbitkan</p>
                <p class="font-body text-body-sm text-on-surface-variant">Silakan kembali lagi nanti untuk informasi terbaru dari kampus.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($posts as $post)
                    <x-post-card :post="$post" heading-tag="h2" />
                @endforeach
            </div>

            <x-pagination :paginator="$posts" aria-label="Paginasi berita" />
        @endif
    </div>
</x-layouts.public>
