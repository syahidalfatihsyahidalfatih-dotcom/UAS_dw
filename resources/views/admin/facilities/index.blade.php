<x-layouts.admin :title="$title">
    <div class="flex flex-col gap-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-headline text-headline-md text-navy-deep">Fasilitas</h1>
                <p class="font-body text-body-md text-on-surface-variant mt-1">Kelola fasilitas kampus beserta gambarnya.</p>
            </div>
            <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal transition-colors duration-[120ms] w-fit">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                Tambah Fasilitas
            </a>
        </div>

        <form method="GET" action="{{ route('admin.facilities.index') }}" class="flex flex-col sm:flex-row gap-2">
            <label for="search-facilities" class="sr-only">Cari nama fasilitas</label>
            <input id="search-facilities" type="search" name="q" value="{{ $search }}" placeholder="Cari nama fasilitas..."
                class="flex-1 px-3.5 py-2.5 rounded-button border border-outline-variant bg-surface text-body-md focus:outline-none focus:border-navy-deep">
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('admin.facilities.index') }}" class="px-4 py-2.5 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-lg">Reset</a>
                @endif
            </div>
        </form>

        <div class="bg-surface border border-outline-variant rounded-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Urutan</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Gambar</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Nama</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Aktif</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($facilities as $facility)
                            <tr class="border-b border-outline-variant last:border-b-0">
                                <td class="px-4 py-3 font-body text-body-sm text-on-surface tabular-nums">{{ $facility->sort_order }}</td>
                                <td class="px-4 py-3">
                                    @if ($facility->image && \Illuminate\Support\Facades\Storage::exists($facility->image))
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::url($facility->image) }}"
                                            alt="Gambar fasilitas {{ $facility->name }}"
                                            class="w-20 h-14 object-cover rounded-button border border-outline-variant"
                                        >
                                    @else
                                        <span class="font-body text-body-sm text-on-surface-variant">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 max-w-xs">
                                    <p class="font-title text-title-md text-navy-deep break-words">{{ $facility->name }}</p>
                                    <p class="font-body text-body-sm text-on-surface-variant break-all">{{ $facility->slug }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($facility->is_active)
                                        <span class="inline-flex px-2 py-0.5 rounded-full bg-green-100 text-green-800 font-label text-label-sm">Aktif</span>
                                    @else
                                        <span class="inline-flex px-2 py-0.5 rounded-full bg-gray-200 text-gray-800 font-label text-label-sm">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <a href="{{ route('admin.facilities.edit', $facility) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-md hover:bg-surface-container-low">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            Ubah
                                        </a>
                                        <x-admin.delete-form
                                            :action="route('admin.facilities.destroy', $facility)"
                                            :message="'Hapus fasilitas ini? Nama: '.$facility->name"
                                        />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center font-body text-body-md text-on-surface-variant">
                                    Belum ada fasilitas{{ $search !== '' ? ' yang sesuai pencarian.' : '.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-pagination :paginator="$facilities" aria-label="Paginasi fasilitas" />
    </div>
</x-layouts.admin>
