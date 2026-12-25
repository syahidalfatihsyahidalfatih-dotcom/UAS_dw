<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Simulator Anjungan Navigasi',
                'slug' => 'simulator-anjungan-navigasi',
                'description' => 'Dilengkapi layar pandang 270 derajat, radar ARPA, dan sistem ECDIS untuk latihan olah gerak kapal dalam berbagai kondisi cuaca.',
                'image' => 'samples/simulator.png',
                'sort_order' => 1,
            ],
            [
                'name' => 'Laboratorium Mesin Kapal',
                'slug' => 'laboratorium-mesin-kapal',
                'description' => 'Ruang kendali mesin utama dan simulator kamar mesin untuk praktikum sistem propulsi, boiler, dan kelistrikan kapal.',
                'image' => 'samples/fasilitas-2.png',
                'sort_order' => 2,
            ],
            [
                'name' => 'Armada Kapal Latih',
                'slug' => 'armada-kapal-latih',
                'description' => 'Tiga unit kapal latih operasional berkapasitas hingga 60 taruna untuk pelayaran praktik laut dan riset oseanografi.',
                'image' => 'samples/ekspedisi.jpg',
                'sort_order' => 3,
            ],
            [
                'name' => 'Perpustakaan Maritim Pusat',
                'slug' => 'perpustakaan-maritim-pusat',
                'description' => 'Menyediakan koleksi literatur pelayaran internasional, jurnal kelautan daring, serta ruang diskusi akademik yang tenang.',
                'image' => 'samples/fasilitas-3.png',
                'sort_order' => 4,
            ],
            [
                'name' => 'Asrama Taruna Nusantara',
                'slug' => 'asrama-taruna-nusantara',
                'description' => 'Kompleks hunian terpadu berkapasitas 1.200 taruna dengan fasilitas pembinaan kedisiplinan, ruang belajar, dan klinik kampus.',
                'image' => 'samples/fasilitas-4.png',
                'sort_order' => 5,
            ],
            [
                'name' => 'Dermaga & Stasiun Riset Pesisir',
                'slug' => 'dermaga-stasiun-riset-pesisir',
                'description' => 'Dermaga latih khusus untuk praktik sekoci penolong, survei hidrografi, dan pemantauan ekosistem pesisir.',
                'image' => 'samples/fasilitas-5.png',
                'sort_order' => 6,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(
                ['slug' => $facility['slug']],
                $facility + ['is_active' => true],
            );
        }
    }
}
