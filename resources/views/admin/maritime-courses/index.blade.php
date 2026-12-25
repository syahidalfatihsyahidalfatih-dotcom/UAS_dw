<x-layouts.admin :title="$title">
    <div class="flex flex-col gap-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-headline text-headline-md text-navy-deep">Pelatihan Bahari</h1>
                <p class="font-body text-body-md text-on-surface-variant mt-1">Kelola program pelatihan dan sertifikasi kepelautan.</p>
            </div>
            <a href="{{ route('admin.maritime-courses.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal transition-colors duration-[120ms] w-fit">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                Tambah Pelatihan
            </a>
        </div>

        <form method="GET" action="{{ route('admin.maritime-courses.index') }}" class="flex flex-col sm:flex-row gap-2">
            <label for="search-courses" class="sr-only">Cari nama pelatihan</label>
            <input id="search-courses" type="search" name="q" value="{{ $search }}" placeholder="Cari nama pelatihan..."
                class="flex-1 px-3.5 py-2.5 rounded-button border border-outline-variant bg-surface text-body-md focus:outline-none focus:border-navy-deep">
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('admin.maritime-courses.index') }}" class="px-4 py-2.5 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-lg">Reset</a>
                @endif
            </div>
        </form>

        <div class="bg-surface border border-outline-variant rounded-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Nama Pelatihan</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Durasi</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Jadwal</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Aktif</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($courses as $course)
                            <tr class="border-b border-outline-variant last:border-b-0">
                                <td class="px-4 py-3 max-w-xs">
                                    <p class="font-title text-title-md text-navy-deep break-words">{{ $course->name }}</p>
                                    <p class="font-body text-body-sm text-on-surface-variant break-all">{{ $course->slug }}</p>
                                </td>
                                <td class="px-4 py-3 font-body text-body-sm text-on-surface whitespace-nowrap">
                                    {{ $course->duration_days ? $course->duration_days.' hari' : '-' }}
                                </td>
                                <td class="px-4 py-3 font-body text-body-sm text-on-surface whitespace-nowrap">
                                    {{ $course->training_ship_schedules_count }} jadwal
                                </td>
                                <td class="px-4 py-3">
                                    @if ($course->is_active)
                                        <span class="inline-flex px-2 py-0.5 rounded-full bg-green-100 text-green-800 font-label text-label-sm">Aktif</span>
                                    @else
                                        <span class="inline-flex px-2 py-0.5 rounded-full bg-gray-200 text-gray-800 font-label text-label-sm">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <a href="{{ route('admin.maritime-courses.edit', $course) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-md hover:bg-surface-container-low">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            Ubah
                                        </a>
                                        <x-admin.delete-form
                                            :action="route('admin.maritime-courses.destroy', $course)"
                                            :message="'Hapus pelatihan ini? Seluruh jadwal kapal latih terkait juga akan terhapus. Nama: '.$course->name"
                                        />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center font-body text-body-md text-on-surface-variant">
                                    Belum ada pelatihan{{ $search !== '' ? ' yang sesuai pencarian.' : '.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-pagination :paginator="$courses" aria-label="Paginasi pelatihan bahari" />
    </div>
</x-layouts.admin>
