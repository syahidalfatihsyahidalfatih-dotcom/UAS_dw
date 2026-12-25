<?php

namespace Database\Seeders;

use App\Models\MaritimeCourse;
use Illuminate\Database\Seeder;

class MaritimeCourseSeeder extends Seeder
{
    public function run(): void
    {
        $requirements = implode("\n", [
            'Usia minimal 18 tahun saat pendaftaran.',
            'Surat keterangan sehat jasmani dan bebas buta warna dari rumah sakit.',
            'Fotokopi KTP atau Kartu Mahasiswa UMN yang masih berlaku.',
            'Mampu berenang dasar minimal jarak 50 meter.',
        ]);

        $courses = [
            [
                'name' => 'Diklat Dasar Keselamatan Laut (BST)',
                'slug' => 'diklat-dasar-keselamatan-laut-bst',
                'summary' => 'Program pelatihan wajib bagi taruna dan pelaut pemula untuk menguasai prosedur keselamatan jiwa di laut sesuai konvensi STCW.',
                'description' => 'Pelatihan ini mencakup empat modul inti: teknik bertahan hidup pribadi di perairan terbuka, pencegahan dan pemadaman kebakaran kapal, pertolongan pertama pada kecelakaan maritim, serta tanggung jawab sosial dan keselamatan kerja di atas kapal. Peserta akan menjalani praktik kolam latih dan pelayaran singkat menggunakan kapal latih kampus.',
                'duration_days' => 14,
                'image' => 'samples/keselamatan-laut.jpg',
            ],
            [
                'name' => 'Navigasi Radar ARPA & Peta Elektronik',
                'slug' => 'navigasi-radar-arpa-peta-elektronik',
                'summary' => 'Penguasaan pengamatan radar laut, pencegahan tubrukan, serta perencanaan rute pelayaran elektronik.',
                'description' => 'Peserta mempelajari cara membaca tampilan radar ARPA, menghitung risiko tubrukan, serta merencanakan rute pelayaran menggunakan peta elektronik (ECDIS). Praktik dilakukan di simulator anjungan dengan skenario lalu lintas laut yang beragam.',
                'duration_days' => 10,
                'image' => 'samples/navigasi-radar.jpg',
            ],
            [
                'name' => 'Operasi & Perawatan Kamar Mesin',
                'slug' => 'operasi-perawatan-kamar-mesin',
                'summary' => 'Praktik jaga kamar mesin, pemeriksaan sistem bahan bakar, serta penanganan gangguan propulsi.',
                'description' => 'Pelatihan ini membekali peserta dengan keterampilan jaga kamar mesin, pembacaan instrumen, perawatan rutin sistem bahan bakar dan pendingin, serta penanganan gangguan propulsi dasar di kapal.',
                'duration_days' => 12,
                'image' => 'samples/pelatihan-2.png',
            ],
            [
                'name' => 'Pelayaran Praktik Hidrografi Pesisir',
                'slug' => 'pelayaran-praktik-hidrografi-pesisir',
                'summary' => 'Praktik survei kedalaman dan pemetaan dasar perairan pesisir menggunakan kapal latih.',
                'description' => 'Peserta mengikuti pelayaran praktik untuk mengoperasikan peralatan survei kedalaman, mencatat data posisi, dan mengolah hasil pengukuran menjadi peta dasar perairan sederhana.',
                'duration_days' => 7,
                'image' => 'samples/ekspedisi.jpg',
            ],
            [
                'name' => 'Keselamatan Kebakaran & Pencegahan Kapal',
                'slug' => 'keselamatan-kebakaran-pencegahan-kapal',
                'summary' => 'Teknik pemadaman kebakaran, penggunaan alat pernapasan, dan pencegahan kebakaran di atas kapal.',
                'description' => 'Peserta mempelajari segitiga api, klasifikasi kebakaran, penggunaan aparatus pernapasan, serta praktik pemadaman dan penyelamatan korban di area latih khusus.',
                'duration_days' => 5,
                'image' => 'samples/pelatihan-1.png',
            ],
            [
                'name' => 'Survival Teknik Bertahan Hidup di Laut',
                'slug' => 'survival-teknik-bertahan-hidup-di-laut',
                'summary' => 'Keterampilan bertahan hidup menggunakan pelampung, rakit penolong, dan isyarat darurat.',
                'description' => 'Pelatihan menekankan kesiapan menghadapi keadaan darurat di laut: cara meninggalkan kapal, naik ke rakit penolong, mengatur persediaan darurat, serta memberikan isyarat pencarian dan pertolongan.',
                'duration_days' => 4,
                'image' => 'samples/keselamatan-laut.jpg',
            ],
            [
                'name' => 'Komunikasi Radio Maritim GMDSS',
                'slug' => 'komunikasi-radio-maritim-gmdss',
                'summary' => 'Pengoperasian perangkat komunikasi radio darurat dan prosedur komunikasi pelayaran.',
                'description' => 'Peserta menguasai penggunaan very high frequency (VHF), radio HF, dan perangkat komunikasi darurat lain sesuai prosedur GMDSS, termasuk penyampaian pesan bahaya, urgent, dan safety.',
                'duration_days' => 8,
                'image' => 'samples/navigasi-radar.jpg',
            ],
            [
                'name' => 'Manajemen Kesehatan & Pertolongan Pertama di Kapal',
                'slug' => 'manajemen-kesehatan-pertolongan-pertama-di-kapal',
                'summary' => 'Penanganan awal cedera dan penyakit umum di atas kapal sebelum mendapat bantuan medis.',
                'description' => 'Peserta belajar melakukan penilaian kondisi korban, pembalutan, pembidaian, resusitasi jantung paru, serta pengelolaan kotak obat kapal sesuai standar pelayaran.',
                'duration_days' => 3,
                'image' => 'samples/pelatihan-2.png',
            ],
            [
                'name' => 'Teknik Navigasi Elektronik ECDIS',
                'slug' => 'teknik-navigasi-elektronik-ecdis',
                'summary' => 'Perencanaan dan pemantauan rute pelayaran menggunakan sistem peta elektronik.',
                'description' => 'Pelatihan berfokus pada pengoperasian ECDIS, pengelolaan peta elektronik, pembuatan rencana pelayaran, serta pemantauan posisi kapal secara elektronik di simulator.',
                'duration_days' => 6,
                'image' => 'samples/simulator.png',
            ],
            [
                'name' => 'Pengenalan Kepelabuhanan & Logistik Maritim',
                'slug' => 'pengenalan-kepelabuhanan-logistik-maritim',
                'summary' => 'Dasar-dasar operasi pelabuhan, terminal peti kemas, dan rantai pasok logistik laut.',
                'description' => 'Peserta mengenal struktur organisasi pelabuhan, alur barang dan dokumen, peralatan terminal, serta prinsip keselamatan kerja di area pelabuhan.',
                'duration_days' => 5,
                'image' => 'samples/pelatihan-1.png',
            ],
        ];

        foreach ($courses as $course) {
            MaritimeCourse::query()->updateOrCreate(
                ['slug' => $course['slug']],
                $course + [
                    'requirements' => $requirements,
                    'is_active' => true,
                ],
            );
        }
    }
}
