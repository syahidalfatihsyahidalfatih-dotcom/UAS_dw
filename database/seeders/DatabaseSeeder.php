<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Isi basis data dengan konten contoh Portal Universitas Maritim Nusantara.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SettingSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            MaritimeCourseSeeder::class,
            PostSeeder::class,
            AnnouncementSeeder::class,
            TrainingShipScheduleSeeder::class,
            SampleImageSeeder::class,
        ]);
    }
}
