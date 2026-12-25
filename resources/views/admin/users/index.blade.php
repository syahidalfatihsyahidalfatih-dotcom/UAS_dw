<x-layouts.admin :title="$title">
    <div class="flex flex-col gap-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-headline text-headline-md text-navy-deep">Manajemen Pengguna</h1>
                <p class="font-body text-body-md text-on-surface-variant mt-1">Kelola akun staf admin dan editor portal.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal transition-colors duration-[120ms] w-fit">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>
                Tambah Pengguna
            </a>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row gap-2">
            <label for="search-users" class="sr-only">Cari nama atau email pengguna</label>
            <input id="search-users" type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau email..."
                class="flex-1 px-3.5 py-2.5 rounded-button border border-outline-variant bg-surface text-body-md focus:outline-none focus:border-navy-deep">
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-lg">Reset</a>
                @endif
            </div>
        </form>

        <div class="bg-surface border border-outline-variant rounded-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Nama</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Email</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Peran</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep">Konten</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-navy-deep text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr class="border-b border-outline-variant last:border-b-0">
                                <td class="px-4 py-3">
                                    <p class="font-title text-title-md text-navy-deep break-words">{{ $user->name }}</p>
                                    @if (auth()->user()->is($user))
                                        <span class="font-label text-label-sm text-on-surface-variant">(Akun Anda)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-body text-body-sm text-on-surface break-all">{{ $user->email }}</td>
                                <td class="px-4 py-3">
                                    @if ($user->role === 'admin')
                                        <span class="inline-flex px-2 py-0.5 rounded-full bg-navy-deep text-on-navy-deep font-label text-label-sm">Admin</span>
                                    @else
                                        <span class="inline-flex px-2 py-0.5 rounded-full bg-gold-container text-on-gold-container font-label text-label-sm">Editor</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-body text-body-sm text-on-surface whitespace-nowrap">
                                    {{ $user->posts_count }} berita &middot; {{ $user->announcements_count }} pengumuman
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-md hover:bg-surface-container-low">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            Ubah
                                        </a>
                                        @if (! auth()->user()->is($user))
                                            <x-admin.delete-form
                                                :action="route('admin.users.destroy', $user)"
                                                :message="'Hapus pengguna ini? Nama: '.$user->name"
                                            />
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center font-body text-body-md text-on-surface-variant">
                                    Belum ada pengguna{{ $search !== '' ? ' yang sesuai pencarian.' : '.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-pagination :paginator="$users" aria-label="Paginasi pengguna" />
    </div>
</x-layouts.admin>
