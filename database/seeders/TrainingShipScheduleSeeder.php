<?php

namespace Database\Seeders;

use App\Models\MaritimeCourse;
use App\Models\TrainingShipSchedule;
use Illuminate\Database\Seeder;

class TrainingShipScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $courseIds = MaritimeCourse::query()->pluck('id', 'slug');

        $schedules = [
            [
                'course_slug' => 'diklat-dasar-keselamatan-laut-bst',
                'ship_name' => 'KRI Latih Nusantara III',
                'departure_port' => 'Tanjung Priok',
                'start_date' => '2027-01-12',
                'end_date' => '2027-01-26',
                'capacity' => 48,
                'status' => 'dijadwalkan',
                'notes' => 'Pelayaran praktik kombinasi modul keselamatan dasar.',
            ],
            [
                'course_slug' => 'navigasi-radar-arpa-peta-elektronik',
                'ship_name' => 'KM Latih Samudra I',
                'departure_port' => 'Tanjung Perak',
                'start_date' => '2027-01-20',
                'end_date' => '2027-01-30',
                'capacity' => 36,
                'status' => 'dijadwalkan',
                'notes' => 'Latihan pencegahan tubrukan di jalur pelayaran padat.',
            ],
            [
                'course_slug' => 'teknik-navigasi-elektronik-ecdis',
                'ship_name' => 'KRI Latih Nusantara III',
                'departure_port' => 'Tanjung Priok',
                'start_date' => '2027-01-05',
                'end_date' => '2027-01-11',
                'capacity' => 48,
                'status' => 'berlangsung',
                'notes' => 'Praktik ECDIS dan perencanaan rute pelayaran.',
            ],
            [
                'course_slug' => 'operasi-perawatan-kamar-mesin',
                'ship_name' => 'KM Latih Cakrawala II',
                'departure_port' => 'Belawan',
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-12',
                'capacity' => 32,
                'status' => 'selesai',
                'notes' => null,
            ],
            [
                'course_slug' => 'pelayaran-praktik-hidrografi-pesisir',
                'ship_name' => 'KRI Latih Nusantara III',
                'departure_port' => 'Makassar',
                'start_date' => '2026-12-15',
                'end_date' => '2026-12-22',
                'capacity' => 40,
                'status' => 'dibatalkan',
                'notes' => 'Dibatalkan karena cuaca buruk di perairan pesisir.',
            ],
            [
                'course_slug' => 'pelayaran-praktik-hidrografi-pesisir',
                'ship_name' => 'KRI Latih Nusantara III',
                'departure_port' => 'Makassar',
                'start_date' => '2026-11-05',
                'end_date' => '2026-11-14',
                'capacity' => 40,
                'status' => 'selesai',
                'notes' => null,
            ],
            [
                'course_slug' => 'keselamatan-kebakaran-pencegahan-kapal',
                'ship_name' => 'KM Latih Samudra I',
                'departure_port' => 'Tanjung Perak',
                'start_date' => '2026-11-18',
                'end_date' => '2026-11-22',
                'capacity' => 36,
                'status' => 'selesai',
                'notes' => null,
            ],
            [
                'course_slug' => 'survival-teknik-bertahan-hidup-di-laut',
                'ship_name' => 'KM Latih Cakrawala II',
                'departure_port' => 'Belawan',
                'start_date' => '2026-10-10',
                'end_date' => '2026-10-13',
                'capacity' => 32,
                'status' => 'selesai',
                'notes' => null,
            ],
            [
                'course_slug' => 'komunikasi-radio-maritim-gmdss',
                'ship_name' => 'KRI Latih Nusantara III',
                'departure_port' => 'Tanjung Priok',
                'start_date' => '2026-10-20',
                'end_date' => '2026-10-27',
                'capacity' => 48,
                'status' => 'selesai',
                'notes' => null,
            ],
            [
                'course_slug' => 'diklat-dasar-keselamatan-laut-bst',
                'ship_name' => 'KM Latih Samudra I',
                'departure_port' => 'Tanjung Perak',
                'start_date' => '2026-09-14',
                'end_date' => '2026-09-27',
                'capacity' => 36,
                'status' => 'selesai',
                'notes' => null,
            ],
            [
                'course_slug' => 'manajemen-kesehatan-pertolongan-pertama-di-kapal',
                'ship_name' => 'KM Latih Cakrawala II',
                'departure_port' => 'Belawan',
                'start_date' => '2026-09-08',
                'end_date' => '2026-09-10',
                'capacity' => 32,
                'status' => 'selesai',
                'notes' => null,
            ],
            [
                'course_slug' => 'diklat-dasar-keselamatan-laut-bst',
                'ship_name' => 'KM Latih Samudra I',
                'departure_port' => 'Tanjung Perak',
                'start_date' => '2027-02-02',
                'end_date' => '2027-02-15',
                'capacity' => 36,
                'status' => 'dijadwalkan',
                'notes' => 'Gelombang II pelatihan keselamatan laut.',
            ],
            [
                'course_slug' => 'pengenalan-kepelabuhanan-logistik-maritim',
                'ship_name' => 'KM Latih Cakrawala II',
                'departure_port' => 'Belawan',
                'start_date' => '2027-02-08',
                'end_date' => '2027-02-12',
                'capacity' => 32,
                'status' => 'dijadwalkan',
                'notes' => null,
            ],
            [
                'course_slug' => 'operasi-perawatan-kamar-mesin',
                'ship_name' => 'KM Latih Samudra I',
                'departure_port' => 'Tanjung Perak',
                'start_date' => '2027-01-18',
                'end_date' => '2027-01-29',
                'capacity' => 36,
                'status' => 'berlangsung',
                'notes' => null,
            ],
            [
                'course_slug' => 'pelayaran-praktik-hidrografi-pesisir',
                'ship_name' => 'KRI Latih Nusantara III',
                'departure_port' => 'Makassar',
                'start_date' => '2026-08-17',
                'end_date' => '2026-08-20',
                'capacity' => 40,
                'status' => 'selesai',
                'notes' => 'Pemetaan batimetri dasar perairan pesisir Teluk Jakarta.',
            ],
        ];

        foreach ($schedules as $schedule) {
            TrainingShipSchedule::query()->updateOrCreate(
                [
                    'maritime_course_id' => $courseIds[$schedule['course_slug']],
                    'ship_name' => $schedule['ship_name'],
                    'start_date' => $schedule['start_date'],
                ],
                [
                    'departure_port' => $schedule['departure_port'],
                    'end_date' => $schedule['end_date'],
                    'capacity' => $schedule['capacity'],
                    'status' => $schedule['status'],
                    'notes' => $schedule['notes'],
                ],
            );
        }
    }
}
