<x-layouts.admin :title="$title">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-md text-navy-deep">Dasbor</h1>
            <p class="font-body text-body-md text-on-surface-variant mt-1">Ringkasan konten dan jadwal kapal latih Universitas Maritim Nusantara.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-surface border border-outline-variant rounded-panel p-5 flex items-center gap-4">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-navy-deep text-gold shrink-0" aria-hidden="true">
                    <span class="material-symbols-outlined text-[24px]">newspaper</span>
                </span>
                <div>
                    <p class="font-body text-body-sm text-on-surface-variant">Berita</p>
                    <p class="font-headline text-headline-md text-navy-deep">{{ $stats['posts'] }}</p>
                </div>
            </div>

            <div class="bg-surface border border-outline-variant rounded-panel p-5 flex items-center gap-4">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-navy-deep text-gold shrink-0" aria-hidden="true">
                    <span class="material-symbols-outlined text-[24px]">campaign</span>
                </span>
                <div>
                    <p class="font-body text-body-sm text-on-surface-variant">Pengumuman</p>
                    <p class="font-headline text-headline-md text-navy-deep">{{ $stats['announcements'] }}</p>
                </div>
            </div>

            <div class="bg-surface border border-outline-variant rounded-panel p-5 flex items-center gap-4">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-navy-deep text-gold shrink-0" aria-hidden="true">
                    <span class="material-symbols-outlined text-[24px]">seakeeping</span>
                </span>
                <div>
                    <p class="font-body text-body-sm text-on-surface-variant">Pelatihan Bahari</p>
                    <p class="font-headline text-headline-md text-navy-deep">{{ $stats['courses'] }}</p>
                </div>
            </div>

            <div class="bg-surface border border-outline-variant rounded-panel p-5 flex items-center gap-4">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-navy-deep text-gold shrink-0" aria-hidden="true">
                    <span class="material-symbols-outlined text-[24px]">calendar_month</span>
                </span>
                <div>
                    <p class="font-body text-body-sm text-on-surface-variant">Jadwal Mendatang</p>
                    <p class="font-headline text-headline-md text-navy-deep">{{ $stats['upcoming_schedules'] }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            <section class="bg-surface border border-outline-variant rounded-panel p-5">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h2 class="font-headline text-title-lg text-navy-deep">Berita Terbaru Diperbarui</h2>
                    <a href="{{ route('admin.posts.index') }}" class="font-label text-label-md text-navy-deep hover:text-gold">Kelola</a>
                </div>

                @forelse ($latestPosts as $post)
                    <div class="py-3 border-b border-outline-variant last:border-b-0 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-title text-title-md text-navy-deep break-words">{{ $post->title }}</p>
                            <p class="font-body text-body-sm text-on-surface-variant mt-0.5">
                                {{ $post->user?->name ?? '-' }} &middot;
                                {{ $post->status === 'published' ? 'Terbit' : 'Draf' }}
                            </p>
                        </div>
                        <a href="{{ route('admin.posts.edit', $post) }}" class="shrink-0 font-label text-label-md text-navy-deep hover:text-gold">Ubah</a>
                    </div>
                @empty
                    <p class="font-body text-body-md text-on-surface-variant">Belum ada berita.</p>
                @endforelse
            </section>

            <section class="bg-surface border border-outline-variant rounded-panel p-5">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h2 class="font-headline text-title-lg text-navy-deep">Jadwal Kapal Latih Mendatang</h2>
                    <a href="{{ route('admin.training-ship-schedules.index') }}" class="font-label text-label-md text-navy-deep hover:text-gold">Kelola</a>
                </div>

                @forelse ($upcomingSchedules as $schedule)
                    <div class="py-3 border-b border-outline-variant last:border-b-0 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-title text-title-md text-navy-deep break-words">{{ $schedule->ship_name }}</p>
                            <p class="font-body text-body-sm text-on-surface-variant mt-0.5 break-words">
                                {{ $schedule->maritimeCourse?->name ?? '-' }} &middot;
                                {{ $schedule->start_date->locale('id')->translatedFormat('j F Y') }}
                            </p>
                        </div>
                        <a href="{{ route('admin.training-ship-schedules.edit', $schedule) }}" class="shrink-0 font-label text-label-md text-navy-deep hover:text-gold">Ubah</a>
                    </div>
                @empty
                    <p class="font-body text-body-md text-on-surface-variant">Belum ada jadwal mendatang.</p>
                @endforelse
            </section>
        </div>
    </div>
</x-layouts.admin>
