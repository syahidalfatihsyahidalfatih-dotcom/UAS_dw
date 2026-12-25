@php
    // Kontak institusi diambil dari tabel settings.
    $contactSettings = \App\Models\Setting::values();

    $contact = [
        'address' => $contactSettings['address'] ?? 'Alamat institusi belum diatur.',
        'email' => $contactSettings['email'] ?? '',
        'phone' => $contactSettings['phone'] ?? '',
    ];
@endphp

<footer class="bg-navy-deep text-on-navy-deep relative overflow-hidden">
    <!-- Ornamen gelombang tipis -->
    <svg class="w-full h-6 text-gold opacity-25 pointer-events-none" viewBox="0 0 1366 24" fill="none" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 12 C 280 2, 560 22, 840 12 C 1080 3, 1240 18, 1366 10" stroke="currentColor" stroke-width="1"></path>
    </svg>

    <div class="max-w-[1280px] mx-auto px-gutter-md md:px-page-margin py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg md:gap-gutter-xl">
        <div class="md:col-span-5 flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-sm">
                <span class="w-9 h-9 rounded-button bg-navy-royal border border-gold flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="5" r="2"></circle>
                        <line x1="12" y1="7" x2="12" y2="21"></line>
                        <path d="M5 12H2a10 10 0 0 0 20 0h-3"></path>
                        <line x1="8" y1="10" x2="16" y2="10"></line>
                    </svg>
                </span>
                <span class="font-headline text-title-lg text-on-navy-deep">Universitas Maritim Nusantara</span>
            </div>
            <div class="flex flex-col gap-gutter-xs font-body text-body-sm text-on-primary-container">
                <p>{{ $contact['address'] }}</p>
                <p>Email: <a href="mailto:{{ $contact['email'] }}" class="hover:text-gold transition-colors duration-[120ms]">{{ $contact['email'] }}</a></p>
                <p class="tabular-nums">Telepon: {{ $contact['phone'] }}</p>
            </div>
        </div>

        <div class="md:col-span-7 grid grid-cols-2 gap-gutter-md md:gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm">
                <h3 class="font-title text-title-md text-gold">Tautan Cepat</h3>
                <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-on-primary-container">
                    <li><a href="{{ route('home') }}" class="hover:text-gold transition-colors duration-[120ms]">Beranda</a></li>
                    <li><a href="{{ route('posts.index') }}" class="hover:text-gold transition-colors duration-[120ms]">Berita Kampus</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="hover:text-gold transition-colors duration-[120ms]">Pengumuman Resmi</a></li>
                    <li><a href="{{ route('vision-mission') }}" class="hover:text-gold transition-colors duration-[120ms]">Visi &amp; Misi</a></li>
                </ul>
            </div>
            <div class="flex flex-col gap-gutter-sm">
                <h3 class="font-title text-title-md text-gold">Akademik &amp; Bahari</h3>
                <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-on-primary-container">
                    <li><a href="{{ route('study-programs.index') }}" class="hover:text-gold transition-colors duration-[120ms]">Program Studi</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="hover:text-gold transition-colors duration-[120ms]">Fasilitas Kampus</a></li>
                    <li><a href="{{ route('courses.index') }}" class="hover:text-gold transition-colors duration-[120ms]">Pelatihan Bahari</a></li>
                    <li><a href="{{ route('schedules.index') }}" class="hover:text-gold transition-colors duration-[120ms]">Jadwal Kapal Latih</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="border-t border-navy-royal">
        <div class="max-w-[1280px] mx-auto px-gutter-md md:px-page-margin py-gutter-md">
            <p class="font-body text-body-sm text-on-primary-container">
                &copy; {{ date('Y') }} Universitas Maritim Nusantara. Hak cipta dilindungi.
            </p>
        </div>
    </div>
</footer>
