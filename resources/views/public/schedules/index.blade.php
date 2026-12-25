<x-layouts.public :title="$title" :meta-description="$metaDescription">
    <div class="max-w-[1280px] mx-auto px-gutter-md md:px-page-margin py-gutter-xl flex flex-col gap-gutter-lg md:gap-gutter-xl">
        <x-page-header
            title="Jadwal Kapal Latih"
            description="Informasi keberangkatan, pelatihan terkait, dan status pelayaran armada kapal latih Universitas Maritim Nusantara."
        />

        <!-- Panel Filter -->
        <section aria-label="Filter jadwal kapal latih" class="bg-surface-container-low border border-outline-variant rounded-card p-gutter-md md:p-gutter-lg">
            <form method="GET" action="{{ route('schedules.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
                <div class="md:col-span-4 flex flex-col gap-gutter-xs">
                    <label for="filter-bulan" class="font-label text-label-md text-navy-deep">Bulan</label>
                    <select
                        id="filter-bulan"
                        name="month"
                        class="w-full h-11 rounded-button border border-outline-variant bg-surface px-gutter-sm text-on-surface font-body text-body-md focus:border-navy-deep focus:outline-none focus:ring-2 focus:ring-navy-deep/20"
                    >
                        <option value="">Semua Bulan</option>
                        @foreach ($monthOptions as $value => $label)
                            <option value="{{ $value }}" @selected($filters['month'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-4 flex flex-col gap-gutter-xs">
                    <label for="filter-status" class="font-label text-label-md text-navy-deep">Status</label>
                    <select
                        id="filter-status"
                        name="status"
                        class="w-full h-11 rounded-button border border-outline-variant bg-surface px-gutter-sm text-on-surface font-body text-body-md focus:border-navy-deep focus:outline-none focus:ring-2 focus:ring-navy-deep/20"
                    >
                        <option value="">Semua Status</option>
                        @foreach ($statusOptions as $value => $label)
                            <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center px-gutter-md h-11 rounded-button bg-gold text-on-gold font-label text-label-lg hover:bg-gold-bright transition-colors duration-[120ms] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold"
                    >
                        Terapkan Filter
                    </button>
                </div>

                <div class="md:col-span-2">
                    @if ($filters['month'] !== null || $filters['status'] !== null)
                        <a
                            href="{{ route('schedules.index') }}"
                            class="w-full inline-flex items-center justify-center px-gutter-md h-11 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-lg hover:bg-surface-container-low transition-colors duration-[120ms]"
                        >
                            Reset Filter
                        </a>
                    @endif
                </div>
            </form>
        </section>

        {{-- Tabel jadwal untuk layar sedang ke atas --}}
        <div class="hidden md:block border border-outline-variant rounded-card overflow-hidden bg-surface-container-lowest shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-navy-deep text-on-navy-deep">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md">Nama Kapal</th>
                            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md">Pelabuhan &amp; Kapasitas</th>
                            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md">Pelatihan Bahari</th>
                            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md">Tanggal Mulai – Selesai</th>
                            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant font-body text-body-md">
                        @forelse ($schedules as $schedule)
                            <tr>
                                <td class="px-gutter-lg py-4 font-title text-title-md text-navy-deep">{{ $schedule['ship_name'] }}</td>
                                <td class="px-gutter-lg py-4 text-on-surface">
                                    <span class="block">{{ $schedule['departure_port'] }}</span>
                                    <span class="block font-body text-body-sm text-on-surface-variant tabular-nums">{{ $schedule['capacity'] }} orang</span>
                                </td>
                                <td class="px-gutter-lg py-4 text-on-surface">
                                    <a
                                        href="{{ route('courses.show', $schedule['course_slug']) }}"
                                        class="hover:text-gold transition-colors duration-[120ms]"
                                    >
                                        {{ $schedule['course_name'] }}
                                    </a>
                                </td>
                                <td class="px-gutter-lg py-4 text-on-surface-variant tabular-nums whitespace-nowrap">{{ $schedule['date_label'] }}</td>
                                <td class="px-gutter-lg py-4">
                                    <x-badge-status :status="$schedule['status']" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-gutter-lg py-10 text-center">
                                    <div class="flex flex-col items-center gap-gutter-sm">
                                        <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">event_busy</span>
                                        <p class="font-title text-title-md text-navy-deep">Belum ada jadwal yang sesuai filter</p>
                                        <p class="font-body text-body-sm text-on-surface-variant">Silakan pilih bulan atau status lain untuk menampilkan daftar pelayaran kapal latih.</p>
                                        <a href="{{ route('schedules.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-navy-deep hover:text-gold transition-colors duration-[120ms]">
                                            <span>Reset Filter</span>
                                            <span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">restart_alt</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kartu jadwal untuk layar kecil --}}
        <div class="md:hidden flex flex-col gap-gutter-sm">
            @forelse ($schedules as $schedule)
                <article class="bg-surface-container-lowest border border-outline-variant rounded-card p-gutter-md shadow-sm flex flex-col gap-gutter-xs">
                    <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                        <h2 class="font-title text-title-md text-navy-deep break-words">{{ $schedule['ship_name'] }}</h2>
                        <x-badge-status :status="$schedule['status']" />
                    </div>
                    <a
                        href="{{ route('courses.show', $schedule['course_slug']) }}"
                        class="font-body text-body-sm text-on-surface hover:text-gold transition-colors duration-[120ms] break-words"
                    >
                        {{ $schedule['course_name'] }}
                    </a>
                    <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $schedule['date_label'] }}</span>
                    <span class="font-body text-body-sm text-on-surface-variant break-words">
                        Pelabuhan: {{ $schedule['departure_port'] }} &middot; Kapasitas: {{ $schedule['capacity'] }} orang
                    </span>
                    @if (! empty($schedule['notes']))
                        <p class="font-body text-body-sm text-on-surface-variant text-pretty pt-gutter-xs border-t border-outline-variant">{{ $schedule['notes'] }}</p>
                    @endif
                </article>
            @empty
                <div class="bg-surface-container-low border border-dashed border-outline-variant rounded-card p-gutter-lg text-center flex flex-col items-center gap-gutter-xs">
                    <span class="material-symbols-outlined text-headline-md text-on-surface-variant" aria-hidden="true">event_busy</span>
                    <p class="font-title text-title-md text-navy-deep">Belum ada jadwal yang sesuai filter</p>
                    <p class="font-body text-body-sm text-on-surface-variant">Silakan pilih bulan atau status lain untuk menampilkan daftar pelayaran kapal latih.</p>
                    <a href="{{ route('schedules.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-navy-deep hover:text-gold transition-colors duration-[120ms] mt-gutter-xs">
                        <span>Reset Filter</span>
                        <span class="material-symbols-outlined text-title-md text-gold" aria-hidden="true">restart_alt</span>
                    </a>
                </div>
            @endforelse
        </div>

        <x-pagination :paginator="$schedules" aria-label="Paginasi jadwal kapal latih" />
    </div>
</x-layouts.public>
