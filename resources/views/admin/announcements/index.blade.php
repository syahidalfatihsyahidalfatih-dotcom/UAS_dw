<x-layouts.admin :title="$title">
    <div class="flex flex-col gap-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-headline text-headline-md text-navy-deep">Pengumuman</h1>
                <p class="font-body text-body-md text-on-surface-variant mt-1">Kelola pengumuman resmi kampus.</p>
            </div>
            <a
                href="{{ route('admin.announcements.create') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal transition-colors duration-[120ms] w-fit"
            >
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                Tambah Pengumuman
            </a>
        </div>

        <form method="GET" action="{{ route('admin.announcements.index') }}" class="flex flex-col sm:flex-row gap-2">
            <label for="search-announcements" class="sr-only">Cari judul pengumuman</label>
            <input
                id="search-announcements"
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari judul pengumuman..."
                class="flex-1 px-3.5 py-2.5 rounded-button border border-outline-variant bg-surface text-body-md focus:outline-none focus:border-navy-deep"
            >
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('admin.announcements.index') }}" class="px-4 py-2.5 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-lg">Reset</a>
                @endif
            </div>
        </form>

        <div class="bg-surface border border-outline-variant rounded-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Judul</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Prioritas</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Status</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Tanggal Terbit</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($announcements as $announcement)
                            <tr class="border-b border-outline-variant last:border-b-0">
                                <td class="px-4 py-3 max-w-xs">
                                    <p class="font-title text-title-md text-navy-deep break-words">{{ $announcement->title }}</p>
                                    <p class="font-body text-body-sm text-on-surface-variant break-all">{{ $announcement->slug }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($announcement->priority === 'penting')
                                        <span class="inline-flex px-2 py-0.5 rounded-full bg-gold-container text-on-gold-container font-label text-label-sm">Penting</span>
                                    @else
                                        <span class="inline-flex px-2 py-0.5 rounded-full bg-gray-200 text-gray-800 font-label text-label-sm">Normal</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($announcement->status === 'published')
                                        <span class="inline-flex px-2 py-0.5 rounded-full bg-green-100 text-green-800 font-label text-label-sm">Terbit</span>
                                    @else
                                        <span class="inline-flex px-2 py-0.5 rounded-full bg-gray-200 text-gray-800 font-label text-label-sm">Draf</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-body text-body-sm text-on-surface whitespace-nowrap">
                                    {{ $announcement->published_at?->locale('id')->translatedFormat('j F Y') ?? '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <a href="{{ route('admin.announcements.edit', $announcement) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-md hover:bg-surface-container-low">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            Ubah
                                        </a>
                                        <x-admin.delete-form
                                            :action="route('admin.announcements.destroy', $announcement)"
                                            :message="'Hapus pengumuman ini? Judul: '.$announcement->title"
                                        />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center font-body text-body-md text-on-surface-variant">
                                    Belum ada pengumuman{{ $search !== '' ? ' yang sesuai pencarian.' : '.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-pagination :paginator="$announcements" aria-label="Paginasi pengumuman admin" />
    </div>
</x-layouts.admin>
