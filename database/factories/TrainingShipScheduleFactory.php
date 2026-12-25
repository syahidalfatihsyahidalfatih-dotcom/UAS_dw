<?php

namespace Database\Factories;

use App\Models\MaritimeCourse;
use App\Models\TrainingShipSchedule;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainingShipSchedule>
 */
class TrainingShipScheduleFactory extends Factory
{
    public function definition(): array
    {
        $startDate = Carbon::instance(fake()->dateTimeBetween('+1 week', '+3 months'))->startOfDay();
        $endDate = $startDate->copy()->addDays(fake()->numberBetween(2, 10));

        return [
            'maritime_course_id' => MaritimeCourse::factory(),
            'ship_name' => 'KM Latih '.fake()->words(2, true),
            'departure_port' => fake()->randomElement(['Tanjung Priok', 'Tanjung Perak', 'Belawan', 'Makassar']),
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'capacity' => fake()->numberBetween(20, 60),
            'status' => fake()->randomElement(['dijadwalkan', 'berlangsung', 'selesai', 'dibatalkan']),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
