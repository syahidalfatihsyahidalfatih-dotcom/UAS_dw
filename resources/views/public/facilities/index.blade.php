<x-layouts.public :title="$title" :meta-description="$metaDescription">
    <div class="max-w-[1280px] mx-auto px-gutter-md md:px-page-margin py-gutter-xl flex flex-col gap-gutter-lg md:gap-gutter-xl">
        <x-page-header
            title="Fasilitas Kampus"
            description="Sarana praktikum, laboratorium simulasi pelayaran, perpustakaan, armada kapal latih, serta asrama taruna berstandar akademik maritim."
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($facilities as $facility)
                <article class="flex flex-col h-full bg-surface-container-lowest border border-outline-variant rounded-card overflow-hidden shadow-sm">
                    <img
                        src="{{ $facility['image_url'] }}"
                        alt="{{ $facility['image_alt'] }}"
                        loading="lazy"
                        class="w-full h-48 object-cover"
                    >
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                        <h2 class="font-title text-title-lg text-navy-deep break-words">{{ $facility['name'] }}</h2>
                        <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $facility['description'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</x-layouts.public>
