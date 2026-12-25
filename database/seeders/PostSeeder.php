<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $editor = User::query()->where('email', 'editor@umn-maritim.ac.id')->firstOrFail();

        $posts = [
            [
                'slug' => 'pelayaran-perdana-ekspedisi-riset-kri-latih-nusantara-iii',
                'title' => 'Pelayaran Perdana Ekspedisi Riset KRI Latih Nusantara III',
                'excerpt' => 'Taruna dan dosen peneliti UMN memulai pemetaan arus laut dalam di Selat Makassar selama dua pekan.',
                'body' => [
                    'Universitas Maritim Nusantara resmi memberangkatkan ekspedisi riset oseanografi terpadu menggunakan kapal latih kampus pada Jumat pagi. Pelayaran yang berlangsung selama empat belas hari ini melibatkan tiga puluh enam taruna tingkat akhir serta delapan dosen peneliti dari Fakultas Ilmu Kelautan dan Fakultas Teknologi Kelautan.',
                    'Fokus utama misi ilmiah tahun ini adalah pemetaan profil arus laut dalam serta pengukuran parameter salinitas dan suhu di jalur pelayaran utama nasional. Data yang dihimpun akan memperkaya basis data hidrografi akademik dan mendukung kajian keselamatan navigasi di perairan timur Indonesia.',
                    'Selain pengambilan sampel oseanografi, para taruna juga menjalani praktik jaga anjungan, olah gerak kapal, serta komunikasi radio maritim sesuai standar konvensi internasional. Seluruh kegiatan dipantau langsung oleh perwira instruktur bersertifikat.',
                ],
                'cover_image' => 'samples/ekspedisi.jpg',
                'published_at' => '2026-12-18',
            ],
            [
                'slug' => 'peresmian-simulator-anjungan-navigasi-digital-generasi-baru',
                'title' => 'Peresmian Simulator Anjungan Navigasi Digital Generasi Baru',
                'excerpt' => 'Fasilitas simulasi radar dan olah gerak kapal berstandar IMO resmi beroperasi untuk praktikum mahasiswa Nautika.',
                'body' => [
                    'Universitas Maritim Nusantara meresmikan simulator anjungan navigasi digital generasi baru di Gedung Laboratorium Pelayaran. Fasilitas ini dilengkapi layar pandang 270 derajat, radar ARPA, serta sistem ECDIS yang mengikuti standar pelatihan internasional.',
                    'Simulator akan digunakan oleh mahasiswa Program Studi Nautika dan peserta pelatihan bahari untuk latihan olah gerak kapal, pencegahan tubrukan, serta penanganan kondisi cuaca ekstrem tanpa risiko di laut.',
                    'Pengoperasian perdana dihadiri perwira instruktur, mitra industri pelayaran, dan perwakilan badan sertifikasi pelaut. Ke depan, fasilitas ini juga dibuka untuk peserta diklat eksternal.',
                ],
                'cover_image' => 'samples/berita-1.png',
                'published_at' => '2026-12-14',
            ],
            [
                'slug' => 'kolaborasi-riset-konservasi-terumbu-karang-bersama-bppl',
                'title' => 'Kolaborasi Riset Konservasi Terumbu Karang Bersama BPPL',
                'excerpt' => 'Fakultas Ilmu Kelautan meluncurkan stasiun pemantau kualitas air pesisir berbasis sensor otonom.',
                'body' => [
                    'Fakultas Ilmu Kelautan Universitas Maritim Nusantara menjalin kerja sama riset dengan Balai Pengelolaan Pesisir dan Laut untuk memantau kesehatan terumbu karang di perairan pesisir utara Jawa.',
                    'Tim peneliti memasang sensor kualitas air otonom yang mengukur suhu, salinitas, kekeruhan, dan kadar oksigen terlarut secara berkala. Data dikirim ke pusat data kampus untuk dianalisis oleh dosen dan mahasiswa.',
                    'Hasil pemantauan akan menjadi dasar rekomendasi pengelolaan kawasan konservasi serta bahan pembelajaran lapangan bagi mahasiswa Oseanografi dan Ilmu Kelautan.',
                ],
                'cover_image' => 'samples/berita-2.png',
                'published_at' => '2026-12-09',
            ],
            [
                'slug' => 'tim-teknik-perkapalan-raih-penghargaan-inovasi-propulsi-hijau',
                'title' => 'Tim Teknik Perkapalan Raih Penghargaan Inovasi Propulsi Hijau',
                'excerpt' => 'Rancangan sistem propulsi hibrida kapal perintis karya mahasiswa UMN memenangkan kompetisi maritim nasional.',
                'body' => [
                    'Tim mahasiswa Program Studi Teknik Perkapalan berhasil meraih penghargaan utama dalam kompetisi inovasi teknologi maritim nasional. Karya yang dilombakan adalah rancangan sistem propulsi hibrida untuk kapal perintis berukuran kecil.',
                    'Sistem tersebut menggabungkan mesin diesel efisien dengan panel surya dan baterai penopang sehingga konsumsi bahan bakar dapat ditekan hingga dua puluh persen pada operasi pelayaran costal.',
                    'Tim berencana melanjutkan pengujian prototipe di Laboratorium Mesin Kapal dan berkoordinasi dengan galangan kapal mitra untuk tahap penerapan.',
                ],
                'cover_image' => 'samples/berita-3.png',
                'published_at' => '2026-12-03',
            ],
            [
                'slug' => 'simposium-nasional-logistik-maritim-dan-kepelabuhanan-2026',
                'title' => 'Simposium Nasional Logistik Maritim dan Kepelabuhanan 2026',
                'excerpt' => 'Para pakar transportasi laut membahas efisiensi koridor tol laut dan digitalisasi pelabuhan nasional.',
                'body' => [
                    'Perpustakaan Maritim Pusat UMN menjadi tuan rumah Simposium Nasional Logistik Maritim dan Kepelabuhanan 2026. Kegiatan ini diikuti akademisi, operator pelabuhan, dan perwakilan pemerintah daerah.',
                    'Diskusi utama menyoroti efisiensi koridor tol laut, integrasi digital antarterminal, serta pengurangan waktu tunggu bongkar muat melalui sistem informasi terpadu.',
                    'Simposium juga menjadi ajang publikasi riset mahasiswa Program Studi Manajemen Kepelabuhanan dan memperluas jejaring kerja sama dengan industri.',
                ],
                'cover_image' => 'samples/berita-4.png',
                'published_at' => '2026-11-27',
            ],
            [
                'slug' => 'sertifikasi-keselamatan-laut-stcw-angkatan-xii-resmi-dibuka',
                'title' => 'Sertifikasi Keselamatan Laut STCW Angkatan XII Resmi Dibuka',
                'excerpt' => 'Pusat Pelatihan Bahari UMN menerima pendaftaran pelatihan dasar keselamatan pelayaran bagi umum dan taruna.',
                'body' => [
                    'Pusat Pelatihan Bahari Universitas Maritim Nusantara membuka pendaftaran Sertifikasi Keselamatan Laut STCW Angkatan XII. Pelatihan ini terbuka bagi taruna, pelaut pemula, dan masyarakat umum yang memenuhi syarat.',
                    'Materi mencakup teknik bertahan hidup di laut, pencegahan dan pemadaman kebakaran kapal, pertolongan pertama, serta tanggung jawab sosial dan keselamatan kerja di atas kapal.',
                    'Peserta akan menjalani praktik di kolam latih dan kapal latih kampus. Informasi jadwal dan pendaftaran dapat diperoleh melalui bagian pelatihan.',
                ],
                'cover_image' => 'samples/berita-5.png',
                'published_at' => '2026-11-21',
            ],
            [
                'slug' => 'workshop-keselamatan-navigasi-digital-bagi-perwira-kapal',
                'title' => 'Workshop Keselamatan Navigasi Digital bagi Perwira Kapal',
                'excerpt' => 'Perwira kapal mitra UMN memperdalam pemanfaatan ECDIS dan radar ARPA dalam pengambilan keputusan di jembatan.',
                'body' => [
                    'Pusat Pelatihan Bahari UMN menyelenggarakan workshop keselamatan navigasi digital bagi perwira kapal dari sejumlah perusahaan pelayaran mitra.',
                    'Peserta berlatih membaca informasi sensor, merencanakan rute elektronik, serta mengambil keputusan cepat ketika menghadapi kondisi lalu lintas laut yang padat.',
                ],
                'cover_image' => 'samples/simulator.png',
                'published_at' => '2026-11-12',
            ],
            [
                'slug' => 'mahasiswa-oseanografi-ikuti-survei-hidrografi-teluk-jakarta',
                'title' => 'Mahasiswa Oseanografi Ikuti Survei Hidrografi Teluk Jakarta',
                'excerpt' => 'Praktik lapangan mengukur kedalaman, arus, dan kualitas air di sejumlah titik pantau pesisir.',
                'body' => [
                    'Sebanyak dua puluh mahasiswa Program Studi Oseanografi mengikuti survei hidrografi di Teluk Jakarta sebagai bagian dari mata kuliah praktik lapangan.',
                    'Mereka mengukur kedalaman perairan, kecepatan arus, serta kualitas air di sejumlah titik pantau untuk membandingkan data lapangan dengan model numerik.',
                ],
                'cover_image' => 'samples/sensor.png',
                'published_at' => '2026-11-05',
            ],
            [
                'slug' => 'kerja-sama-umn-dan-galangan-kapal-nasional-untuk-praktik-industri',
                'title' => 'Kerja Sama UMN dan Galangan Kapal Nasional untuk Praktik Industri',
                'excerpt' => 'Mahasiswa Teknik Perkapalan akan menjalani praktik industri di fasilitas galangan mitra.',
                'body' => [
                    'Universitas Maritim Nusantara menandatangani perjanjian kerja sama dengan galangan kapal nasional untuk penyediaan tempat praktik industri bagi mahasiswa Teknik Perkapalan.',
                    'Mahasiswa akan terlibat dalam proses perancangan, pemeliharaan, dan pengujian konstruksi kapal sesuai standar keselamatan kerja galangan.',
                ],
                'cover_image' => 'samples/berita-3.png',
                'published_at' => '2026-10-28',
            ],
            [
                'slug' => 'pelantikan-pengurus-badan-eksekutif-mahasiswa-periode-2026-2027',
                'title' => 'Pelantikan Pengurus Badan Eksekutif Mahasiswa Periode 2026/2027',
                'excerpt' => 'Pengurus baru BEM UMN siap menjalankan program kemahasiswaan bertema kepemimpinan bahari.',
                'body' => [
                    'Badan Eksekutif Mahasiswa Universitas Maritim Nusantara melangsungkan pelantikan pengurus periode 2026/2027 di Aula Serbaguna Kampus.',
                    'Kepengurusan baru mengusung program kerja bertema kepemimpinan bahari, penguatan literasi maritim, serta kegiatan pengabdian di kampung pesisir.',
                ],
                'cover_image' => 'samples/berita-5.png',
                'published_at' => '2026-10-19',
            ],
            [
                'slug' => 'seminar-nasional-ekonomi-biru-dan-ketahanan-pangan-pesisir',
                'title' => 'Seminar Nasional Ekonomi Biru dan Ketahanan Pangan Pesisir',
                'excerpt' => 'Akademisi dan pelaku usaha pesisir berdiskusi tentang budidaya berkelanjutan dan rantai nilai hasil laut.',
                'body' => [
                    'Universitas Maritim Nusantara menyelenggarakan seminar nasional ekonomi biru untuk membahas peluang dan tantangan pengelolaan sumber daya laut secara berkelanjutan.',
                    'Seminar menghadirkan pembicara dari kalangan akademisi, pelaku usaha perikanan, dan pengelola kawasan konservasi pesisir.',
                ],
                'cover_image' => 'samples/berita-4.png',
                'published_at' => '2026-10-10',
            ],
            [
                'slug' => 'penerimaan-taruna-baru-jalur-prestasi-maritim-dibuka',
                'title' => 'Penerimaan Taruna Baru Jalur Prestasi Maritim Dibuka',
                'excerpt' => 'Calon mahasiswa berprestasi di bidang akademik, olahraga, dan kemaritiman dapat mendaftar hingga akhir November.',
                'body' => [
                    'Panitia penerimaan mahasiswa baru Universitas Maritim Nusantara membuka pendaftaran taruna baru melalui jalur prestasi maritim untuk tahun akademik 2027/2028.',
                    'Jalur ini memberikan kesempatan bagi lulusan sekolah menengah yang memiliki prestasi akademik, olahraga, atau kegiatan kemaritiman untuk memperoleh keringanan biaya pendidikan.',
                ],
                'cover_image' => 'samples/berita-1.png',
                'published_at' => '2026-10-02',
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'user_id' => $editor->id,
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => implode("\n\n", $post['body']),
                    'cover_image' => $post['cover_image'],
                    'status' => 'published',
                    'published_at' => $post['published_at'],
                ],
            );
        }
    }
}
