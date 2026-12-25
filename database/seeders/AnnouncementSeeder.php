<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $editor = User::query()->where('email', 'editor@umn-maritim.ac.id')->firstOrFail();

        $announcements = [
            [
                'slug' => 'batas-akhir-pendaftaran-pelatihan-keselamatan-laut-gelombang-i',
                'title' => 'Batas Akhir Pendaftaran Pelatihan Keselamatan Laut Gelombang I',
                'body' => [
                    'Calon peserta Pelatihan Keselamatan Laut Gelombang I diwajibkan melengkapi seluruh berkas pendaftaran, termasuk surat keterangan sehat dari rumah sakit dan sertifikat kemampuan renang dasar, paling lambat 10 Januari 2027.',
                    'Pendaftaran yang melewati batas waktu tersebut akan dialihkan ke gelombang berikutnya sesuai ketersediaan kuota. Informasi lebih lanjut dapat ditanyakan ke bagian Pelatihan Bahari.',
                ],
                'priority' => 'penting',
                'published_at' => '2026-12-22',
            ],
            [
                'slug' => 'jadwal-herregistrasi-semester-genap-tahun-akademik-2026-2027',
                'title' => 'Jadwal Herregistrasi Semester Genap Tahun Akademik 2026/2027',
                'body' => [
                    'Herregistrasi Semester Genap Tahun Akademik 2026/2027 dilaksanakan secara daring mulai 5 hingga 16 Januari 2027. Seluruh mahasiswa aktif jenjang D3, S1, dan S2 wajib melakukan pengisian KRS dan verifikasi pembayaran UKT.',
                    'Mahasiswa yang belum menyelesaikan herregistrasi hingga batas akhir akan dikenakan status nonaktif sementara sampai proses administrasi dilengkapi.',
                ],
                'priority' => 'penting',
                'published_at' => '2026-12-19',
            ],
            [
                'slug' => 'pembaruan-jadwal-keberangkatan-kapal-latih-periode-januari-2027',
                'title' => 'Pembaruan Jadwal Keberangkatan Kapal Latih Periode Januari 2027',
                'body' => [
                    'Berdasarkan hasil koordinasi dengan otoritas pelabuhan, terdapat penyesuaian pelabuhan sandar untuk pelayaran praktik navigasi pesisir menggunakan KM Latih Samudra I pada periode Januari 2027.',
                    'Peserta diharapkan memeriksa kembali jadwal terbaru pada halaman Jadwal Kapal Latih sebelum keberangkatan.',
                ],
                'priority' => 'normal',
                'published_at' => '2026-12-15',
            ],
            [
                'slug' => 'rekrutmen-asisten-laboratorium-simulator-navigasi-dan-permesinan',
                'title' => 'Rekrutmen Asisten Laboratorium Simulator Navigasi dan Permesinan',
                'body' => [
                    'Laboratorium Pelayaran dan Laboratorium Mesin Kapal membuka rekrutmen asisten laboratorium untuk semester genap. Kesempatan ini terbuka bagi mahasiswa semester 5 dan 7 dengan IPK minimal 3,30.',
                    'Berkas lamaran diserahkan ke bagian akademik fakultas masing-masing paling lambat 30 Desember 2026.',
                ],
                'priority' => 'normal',
                'published_at' => '2026-12-10',
            ],
            [
                'slug' => 'pengumuman-libur-akademik-akhir-tahun-2026',
                'title' => 'Pengumuman Libur Akademik Akhir Tahun 2026',
                'body' => [
                    'Sehubungan dengan cuti bersama akhir tahun, seluruh kegiatan perkuliahan dan layanan administrasi kampus diliburkan mulai 24 Desember 2026 hingga 1 Januari 2027.',
                    'Layanan administrasi kembali dibuka pada 2 Januari 2027 sesuai jam kerja reguler.',
                ],
                'priority' => 'normal',
                'published_at' => '2026-12-05',
            ],
            [
                'slug' => 'pembukaan-pendaftaran-pelatihan-navigasi-radar-arpa-gelombang-ii',
                'title' => 'Pembukaan Pendaftaran Pelatihan Navigasi Radar ARPA Gelombang II',
                'body' => [
                    'Pusat Pelatihan Bahari membuka pendaftaran Pelatihan Navigasi Radar ARPA & Peta Elektronik Gelombang II. Pelatihan berlangsung selama 10 hari di simulator anjungan.',
                    'Peserta yang dinyatakan lulus akan memperoleh sertifikat kompetensi yang diakui industri pelayaran.',
                ],
                'priority' => 'normal',
                'published_at' => '2026-11-28',
            ],
            [
                'slug' => 'jadwal-ujian-tengah-semester-ganjil-2026-2027',
                'title' => 'Jadwal Ujian Tengah Semester Ganjil 2026/2027',
                'body' => [
                    'Ujian Tengah Semester Ganjil 2026/2027 dilaksanakan pada 23 hingga 30 November 2026. Jadwal rinci per mata kuliah dapat diakses melalui akun akademik masing-masing mahasiswa.',
                ],
                'priority' => 'normal',
                'published_at' => '2026-11-20',
            ],
            [
                'slug' => 'pemberitahuan-pemeliharaan-sistem-informasi-akademik',
                'title' => 'Pemberitahuan Pemeliharaan Sistem Informasi Akademik',
                'body' => [
                    'Dalam rangka peningkatan kualitas layanan, sistem informasi akademik akan menjalani pemeliharaan terjadwal pada Sabtu, 15 November 2026 pukul 22.00 hingga Minggu, 16 November 2026 pukul 04.00.',
                    'Selama proses pemeliharaan, mahasiswa dan dosen tidak dapat mengakses layanan akademik daring.',
                ],
                'priority' => 'normal',
                'published_at' => '2026-11-14',
            ],
            [
                'slug' => 'batas-pengumpulan-laporan-praktik-kerja-lapangan-semester-ganjil',
                'title' => 'Batas Pengumpulan Laporan Praktik Kerja Lapangan Semester Ganjil',
                'body' => [
                    'Mahasiswa yang mengikuti Praktik Kerja Lapangan semester ganjil wajib mengumpulkan laporan akhir paling lambat 12 Desember 2026 melalui dosen pembimbing akademik masing-masing.',
                ],
                'priority' => 'normal',
                'published_at' => '2026-11-08',
            ],
            [
                'slug' => 'sosialisasi-program-pertukaran-pelajar-maritim-internasional',
                'title' => 'Sosialisasi Program Pertukaran Pelajar Maritim Internasional',
                'body' => [
                    'Kantor Urusan Internasional mengundang mahasiswa semester 4 ke atas untuk mengikuti sosialisasi program pertukaran pelajar maritim internasional pada 6 November 2026 di Aula Serbaguna.',
                ],
                'priority' => 'normal',
                'published_at' => '2026-11-01',
            ],
            [
                'slug' => 'penyesuaian-jam-layanan-administrasi-selama-hari-libur-nasional',
                'title' => 'Penyesuaian Jam Layanan Administrasi Selama Hari Libur Nasional',
                'body' => [
                    'Sehubungan dengan hari libur nasional, layanan administrasi kampus tutup pada tanggal yang ditetapkan pemerintah dan kembali beroperasi pada hari kerja berikutnya.',
                ],
                'priority' => 'normal',
                'published_at' => '2026-10-25',
            ],
            [
                'slug' => 'pengumuman-hasil-seleksi-beasiswa-prestasi-maritim-2026',
                'title' => 'Pengumuman Hasil Seleksi Beasiswa Prestasi Maritim 2026',
                'body' => [
                    'Panitia seleksi telah menetapkan daftar penerima Beasiswa Prestasi Maritim 2026. Daftar nama penerima dapat dilihat melalui papan pengumuman fakultas dan akun akademik masing-masing.',
                ],
                'priority' => 'normal',
                'published_at' => '2026-10-18',
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::query()->updateOrCreate(
                ['slug' => $announcement['slug']],
                [
                    'user_id' => $editor->id,
                    'title' => $announcement['title'],
                    'body' => implode("\n\n", $announcement['body']),
                    'priority' => $announcement['priority'],
                    'status' => 'published',
                    'published_at' => $announcement['published_at'],
                ],
            );
        }
    }
}
