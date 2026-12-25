<x-layouts.admin :title="$title">
    <div class="flex flex-col gap-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-headline text-headline-md text-navy-deep">Jadwal Kapal Latih</h1>
                <p class="font-body text-body-md text-on-surface-variant mt-1">Kelola jadwal keberangkatan dan status pelayaran kapal latih.</p>
            </div>
            <a href="{{ route('admin.training-ship-schedules.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal transition-colors duration-[120ms] w-fit">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                Tambah Jadwal
            </a>
        </div>

        <form method="GET" action="{{ route('admin.training-ship-schedules.index') }}" class="flex flex-col md:flex-row gap-2">
            <label for="search-schedules" class="sr-only">Cari nama kapal</label>
            <input id="search-schedules" type="search" name="q" value="{{ $search }}" placeholder="Cari nama kapal..."
                class="flex-1 px-3.5 py-2.5 rounded-button border border-outline-variant bg-surface text-body-md focus:outline-none focus:border-navy-deep">
            <label for="filter-status" class="sr-only">Filter status</label>
            <select id="filter-status" name="status"
                class="px-3.5 py-2.5 rounded-button border border-outline-variant bg-surface text-body-md focus:outline-none focus:border-navy-deep md:w-52">
                <option value="">Semua Status</option>
                @foreach (['dijadwalkan' => 'Dijadwalkan', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $value => $label)
                    <option value="{{ $value }}" @selected($statusFilter === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal">Cari</button>
                @if ($search !== '' || $statusFilter !== null)
                    <a href="{{ route('admin.training-ship-schedules.index') }}" class="px-4 py-2.5 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-lg">Reset</a>
                @endif
            </div>
        </form>

        <div class="bg-surface border border-outline-variant rounded-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Kapal &amp; Pelabuhan</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Pelatihan</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Tanggal</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Kapasitas</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Status</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($schedules as $schedule)
                            <tr class="border-b border-outline-variant last:border-b-0">
                                <td class="px-4 py-3">
                                    <p class="font-title text-title-md text-navy-deep break-words">{{ $schedule->ship_name }}</p>
                                    <p class="font-body text-body-sm text-on-surface-variant">{{ $schedule->departure_port }}</p>
                                </td>
                                <td class="px-4 py-3 font-body text-body-sm text-on-surface max-w-xs break-words">
                                    {{ $schedule->maritimeCourse?->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3 font-body text-body-sm text-on-surface whitespace-nowrap">
                                    {{ $schedule->start_date->locale('id')->translatedFormat('j F Y') }}<br>
                                    <span class="text-on-surface-variant">s.d. {{ $schedule->end_date->locale('id')->translatedFormat('j F Y') }}</span>
                                </td>
                                <td class="px-4 py-3 font-body text-body-sm text-on-surface whitespace-nowrap">{{ $schedule->capacity }} orang</td>
                                <td class="px-4 py-3">
                                    @php
                                        $badge = [
                                            'dijadwalkan' => 'bg-blue-100 text-blue-800',
                                            'berlangsung' => 'bg-amber-100 text-amber-900',
                                            'selesai' => 'bg-green-100 text-green-800',
                                            'dibatalkan' => 'bg-red-100 text-red-800',
                                        ][$schedule->status] ?? 'bg-gray-200 text-gray-800';
                                    @endphp
                                    <span class="inline-flex px-2 py-0.5 rounded-full {{ $badge }} font-label text-label-sm">
                                        {{ ucfirst($schedule->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <a href="{{ route('admin.training-ship-schedules.edit', $schedule) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-md hover:bg-surface-container-low">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            Ubah
                                        </a>
                                        <x-admin.delete-form
                                            :action="route('admin.training-ship-schedules.destroy', $schedule)"
                                            :message="'Hapus jadwal kapal ini? Kapal: '.$schedule->ship_name"
                                        />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center font-body text-body-md text-on-surface-variant">
                                    Belum ada jadwal{{ ($search !== '' || $statusFilter !== null) ? ' yang sesuai filter.' : '.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-pagination :paginator="$schedules" aria-label="Paginasi jadwal kapal latih" />
    </div>
</x-layouts.admin>
