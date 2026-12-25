<x-layouts.public :title="$title" :meta-description="$metaDescription">
    <div class="max-w-[1280px] mx-auto px-gutter-md md:px-page-margin py-gutter-xl flex flex-col gap-gutter-lg md:gap-gutter-xl">
        <x-page-header
            title="Program Studi"
            description="Pilihan program pendidikan tinggi jenjang Diploma (D3), Sarjana (S1), dan Magister (S2) di bidang kelautan, pelayaran, dan teknologi maritim."
        />

        @php
            $degreeBadgeClasses = [
                'D3' => 'bg-gold-container text-on-gold-container',
                'S1' => 'bg-secondary-container text-on-secondary-container',
                'S2' => 'bg-navy-deep text-on-navy-deep',
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($programs as $program)
                @php $badgeClass = $degreeBadgeClasses[$program['degree']] ?? 'bg-surface-container text-on-surface-variant'; @endphp
                <article class="bg-surface-container-lowest border border-outline-variant rounded-card p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-md {{ $badgeClass }}">
                                {{ $program['degree'] }}
                            </span>
                            <span class="material-symbols-outlined text-title-lg text-gold" aria-hidden="true">{{ $program['icon'] }}</span>
                        </div>
                        <h2 class="font-title text-title-lg text-navy-deep break-words">{{ $program['name'] }}</h2>
                        <p class="font-label text-label-sm text-secondary">{{ $program['faculty'] }}</p>
                        <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $program['description'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</x-layouts.public>
