<x-layouts.public :title="$title" :meta-description="$metaDescription">
    <div class="max-w-[1280px] mx-auto px-gutter-md md:px-page-margin py-gutter-xl flex flex-col gap-gutter-lg md:gap-gutter-xl">
        <x-page-header
            title="Visi & Misi"
            description="Arah strategis Universitas Maritim Nusantara dalam penyelenggaraan tridharma perguruan tinggi dan pengembangan sumber daya kelautan nasional."
        />

        <!-- Kartu Visi -->
        <section class="bg-navy-deep text-on-navy-deep rounded-panel p-gutter-lg md:p-gutter-xl border border-navy-royal shadow-sm flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-headline-md text-gold" aria-hidden="true">visibility</span>
                <h2 class="font-headline text-headline-sm md:text-headline-md text-gold">Visi Universitas</h2>
            </div>
            <p class="font-headline text-title-lg md:text-headline-sm text-on-navy-deep max-w-4xl text-pretty">
                {{ $settings['visi'] }}
            </p>
        </section>

        <!-- Daftar Misi Bernomor -->
        <section class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-headline text-headline-md text-navy-deep">Misi Universitas</h2>
                <div class="w-12 h-1 bg-gold rounded-full"></div>
            </div>

            <ol class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md md:gap-gutter-lg">
                @foreach ($settings['misi'] as $index => $misi)
                    <li class="bg-surface-container-lowest border border-outline-variant rounded-card p-gutter-md md:p-gutter-lg shadow-sm flex items-start gap-gutter-sm md:gap-gutter-md">
                        <span class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-gold text-on-gold font-headline text-label-lg md:text-title-md flex items-center justify-center shrink-0 tabular-nums">
                            {{ $index + 1 }}
                        </span>
                        <div class="flex flex-col gap-gutter-xs min-w-0">
                            <h3 class="font-title text-title-md text-navy-deep break-words">{{ $misi['title'] }}</h3>
                            <p class="font-body text-body-sm md:text-body-md text-on-surface-variant text-pretty">{{ $misi['description'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>
    </div>
</x-layouts.public>
