<x-layouts.public :title="$title" :meta-description="$metaDescription">
    <div class="max-w-[1280px] mx-auto px-gutter-md md:px-page-margin py-gutter-xl flex flex-col gap-gutter-lg md:gap-gutter-xl">
        <x-page-header
            title="Pelatihan Bahari"
            description="Program diklat keterampilan kepelautan, keselamatan laut, dan praktik pelayaran singkat bersertifikat resmi."
        />

        @if ($courses->isEmpty())
            <div class="bg-surface-container-low border border-dashed border-outline-variant rounded-card p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">sailing</span>
                <p class="font-title text-title-md text-navy-deep">Belum ada program pelatihan</p>
                <p class="font-body text-body-sm text-on-surface-variant">Silakan kembali lagi nanti untuk informasi pelatihan terbaru.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($courses as $course)
                    <x-course-card :course="$course" heading-tag="h2" />
                @endforeach
            </div>

            <x-pagination :paginator="$courses" aria-label="Paginasi pelatihan" />
        @endif
    </div>
</x-layouts.public>
