<x-layouts.public :title="$title" :meta-description="$metaDescription">
    <div class="max-w-[1280px] mx-auto px-gutter-md md:px-page-margin py-gutter-xl flex flex-col gap-gutter-lg md:gap-gutter-xl">
        <x-page-header
            title="Pengumuman Resmi"
            description="Pemberitahuan akademik, administrasi registrasi, serta jadwal pelatihan dan pelayaran Universitas Maritim Nusantara."
        />

        @if ($announcements->isEmpty())
            <div class="bg-surface-container-low border border-dashed border-outline-variant rounded-card p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">campaign</span>
                <p class="font-title text-title-md text-navy-deep">Belum ada pengumuman resmi</p>
                <p class="font-body text-body-sm text-on-surface-variant">Silakan kembali lagi nanti untuk informasi terbaru dari kampus.</p>
            </div>
        @else
            <div class="flex flex-col gap-gutter-md">
                @foreach ($announcements as $announcement)
                    <x-announcement-card :announcement="$announcement" mode="list" />
                @endforeach
            </div>

            <x-pagination :paginator="$announcements" aria-label="Paginasi pengumuman" />
        @endif
    </div>
</x-layouts.public>
