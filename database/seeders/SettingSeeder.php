<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'hero_title' => 'Universitas Maritim Nusantara',
            'hero_subtitle' => 'Pusat unggulan pendidikan tinggi kelautan, teknologi perkapalan, dan pelatihan bahari berstandar internasional untuk membangun kedaulatan maritim Indonesia.',
            'rector_name' => 'Prof. Dr. Ir. Hendrawan Kusuma, M.Mar.',
            'rector_title' => 'Rektor Universitas Maritim Nusantara',
            'rector_welcome' => '“Sebagai bangsa bahari, masa depan kita ditentukan oleh kualitas sumber daya manusia yang menguasai ilmu kelautan, keselamatan pelayaran, dan inovasi teknologi maritim. Universitas Maritim Nusantara berkomitmen menempa lulusan yang disiplin, berintegritas, dan siap mengabdi di samudera.”',
            'rector_photo' => 'samples/rektor.png',
            'visi' => '“Menjadi universitas maritim rujukan di Asia Tenggara pada tahun 2035 yang unggul dalam ilmu kelautan, teknologi perkapalan berkelanjutan, dan pelatihan bahari berstandar global.”',
            'misi' => implode("\n", [
                'Pendidikan Tinggi Kelautan Unggul|Menyelenggarakan pendidikan vokasi, sarjana, dan pascasarjana berbasis kurikulum maritim internasional serta disiplin ketarunaan.',
                'Riset & Inovasi Teknologi Maritim|Mengembangkan penelitian terapan di bidang perkapalan ramah lingkungan, navigasi digital, dan konservasi sumber daya laut nusantara.',
                'Pelatihan & Sertifikasi Kepelautan|Memperkuat kompetensi keselamatan pelayaran melalui armada kapal latih dan simulator anjungan sesuai konvensi STCW.',
                'Pengabdian Masyarakat Pesisir|Membangun kemitraan strategis dengan industri pelabuhan, pemerintah daerah, dan komunitas nelayan untuk ketahanan maritim.',
            ]),
            'address' => 'Jl. Pelabuhan Nusantara No. 88, Tanjung Priok, Jakarta Utara 14310',
            'email' => 'humas@umn-maritim.ac.id',
            'phone' => '(021) 4390-8812',
        ];

        foreach ($settings as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }
    }
}
