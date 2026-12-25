<x-layouts.public :title="$title" :meta-description="$metaDescription">
    <div class="max-w-[1280px] mx-auto px-gutter-md md:px-page-margin py-gutter-xl flex flex-col gap-gutter-lg md:gap-gutter-xl">
        <a
            href="{{ route('courses.index') }}"
            class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-navy-deep hover:text-gold transition-colors duration-[120ms] w-fit"
        >
            <span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Pelatihan</span>
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg md:gap-gutter-xl">
            <!-- Konten Pelatihan -->
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg min-w-0">
                <div class="flex flex-col gap-gutter-sm">
                    <span class="inline-flex w-fit px-gutter-sm py-gutter-xs rounded-full bg-gold-container text-on-gold-container font-label text-label-md tabular-nums">
                        Durasi: {{ $course['duration_days'] }} hari
                    </span>
                    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-navy-deep text-balance break-words">
                        {{ $course['name'] }}
                    </h1>
                    <p class="font-body text-body-md md:text-body-lg text-on-surface-variant text-pretty">
                        {{ $course['summary'] }}
                    </p>
                </div>

                <img
                    src="{{ $course['image_url'] }}"
                    alt="{{ $course['image_alt'] }}"
                    class="w-full h-56 md:h-80 object-cover rounded-card border border-outline-variant"
                >

                <section class="flex flex-col gap-gutter-sm">
                    <h2 class="font-headline text-headline-sm text-navy-deep">Deskripsi Lengkap</h2>
                    <p class="font-body text-body-md text-on-surface max-w-prose text-pretty break-words">
                        {{ $course['description'] }}
                    </p>
                </section>

                <!-- Jadwal Kapal Latih Terkait -->
                <section class="flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-sm text-navy-deep">Jadwal Kapal Latih Terkait</h2>

                    @if (empty($schedules))
                        <div class="bg-surface-container-low border border-dashed border-outline-variant rounded-card p-gutter-lg text-center flex flex-col items-center gap-gutter-xs">
                            <span class="material-symbols-outlined text-headline-md text-on-surface-variant" aria-hidden="true">event_busy</span>
                            <p class="font-title text-title-md text-navy-deep">Belum ada jadwal kapal latih untuk pelatihan ini</p>
                            <p class="font-body text-body-sm text-on-surface-variant">Silakan periksa halaman Jadwal Kapal Latih untuk jadwal pelayaran lainnya.</p>
                        </div>
                    @else
                        <!-- Tabel jadwal untuk layar sedang ke atas -->
                        <div class="hidden md:block border border-outline-variant rounded-card overflow-hidden bg-surface-container-lowest">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead class="bg-surface-container-low border-b border-outline-variant">
                                        <tr>
                                            <th class="px-gutter-md py-3 font-label text-label-md text-navy-deep">Nama Kapal</th>
                                            <th class="px-gutter-md py-3 font-label text-label-md text-navy-deep">Tanggal Mulai – Selesai</th>
                                            <th class="px-gutter-md py-3 font-label text-label-md text-navy-deep">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-outline-variant font-body text-body-md">
                                        @foreach ($schedules as $schedule)
                                            <tr>
                                                <td class="px-gutter-md py-3 text-navy-deep font-title text-title-md">{{ $schedule['ship_name'] }}</td>
                                                <td class="px-gutter-md py-3 text-on-surface-variant tabular-nums whitespace-nowrap">{{ $schedule['date_label'] }}</td>
                                                <td class="px-gutter-md py-3">
                                                    <x-badge-status :status="$schedule['status']" />
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Kartu jadwal untuk layar kecil -->
                        <div class="md:hidden flex flex-col gap-gutter-sm">
                            @foreach ($schedules as $schedule)
                                <article class="bg-surface-container-lowest border border-outline-variant rounded-card p-gutter-md shadow-sm flex flex-col gap-gutter-xs">
                                    <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                                        <h3 class="font-title text-title-md text-navy-deep break-words">{{ $schedule['ship_name'] }}</h3>
                                        <x-badge-status :status="$schedule['status']" />
                                    </div>
                                    <p class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $schedule['date_label'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            <!-- Sidebar Persyaratan -->
            <aside class="lg:col-span-4 min-w-0">
                <div class="bg-surface-container-low border border-outline-variant rounded-card p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs border-b border-outline-variant pb-gutter-sm">
                        <h2 class="font-headline text-headline-sm text-navy-deep">Persyaratan Peserta</h2>
                        <div class="w-10 h-1 bg-gold rounded-full"></div>
                    </div>
                    <ul class="flex flex-col gap-gutter-sm font-body text-body-md text-on-surface">
                        @foreach ($course['requirements'] as $requirement)
                            <li class="flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-title-md text-gold shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                <span class="break-words">{{ $requirement }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.public>
