<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'name' => 'Nautika',
                'slug' => 'nautika',
                'degree' => 'D3',
                'faculty' => 'Fakultas Ilmu Pelayaran',
                'description' => 'Mempersiapkan perwira dek kapal niaga yang menguasai navigasi elektronik, olah gerak kapal, dan hukum maritim internasional.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Teknika',
                'slug' => 'teknika',
                'degree' => 'D3',
                'faculty' => 'Fakultas Ilmu Pelayaran',
                'description' => 'Mendidik ahli mesin kapal dalam pengoperasian, perawatan sistem propulsi diesel, dan kelistrikan kapal laut.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Teknik Perkapalan',
                'slug' => 'teknik-perkapalan',
                'degree' => 'S1',
                'faculty' => 'Fakultas Teknologi Kelautan',
                'description' => 'Fokus pada perancangan konstruksi lambung kapal, hidrodinamika, serta teknologi galangan kapal modern.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Oseanografi',
                'slug' => 'oseanografi',
                'degree' => 'S1',
                'faculty' => 'Fakultas Ilmu Kelautan',
                'description' => 'Mempelajari dinamika arus laut, pemodelan gelombang, survei hidrografi, dan mitigasi bencana pesisir.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Manajemen Kepelabuhanan',
                'slug' => 'manajemen-kepelabuhanan',
                'degree' => 'S1',
                'faculty' => 'Fakultas Ekonomi Maritim',
                'description' => 'Mengelola operasi terminal peti kemas, rantai pasok logistik laut, serta kepabeanan pelayaran niaga.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Magister Teknologi Maritim',
                'slug' => 'magister-teknologi-maritim',
                'degree' => 'S2',
                'faculty' => 'Sekolah Pascasarjana',
                'description' => 'Program riset lanjutan rekayasa struktur lepas pantai, sistem transportasi laut, dan kebijakan kelautan.',
                'sort_order' => 6,
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => $program['slug']],
                $program + ['is_active' => true],
            );
        }
    }
}
