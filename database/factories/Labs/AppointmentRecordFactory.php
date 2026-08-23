<?php

namespace Database\Factories\Labs;

use App\Models\Labs\AppointmentRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<AppointmentRecord> */
final class AppointmentRecordFactory extends Factory
{
    protected $model = AppointmentRecord::class;

    public function definition(): array
    {
        return [
            'resource_key' => fake()->unique()->uuid(),
            'starts_at' => now(),
            'ends_at' => now()->addHour(),
            'status' => 'pending',
            'version' => 1,
        ];
    }
}
