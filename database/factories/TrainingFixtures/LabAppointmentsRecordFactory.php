<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabAppointmentsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabAppointmentsRecord> */
final class LabAppointmentsRecordFactory extends Factory
{
    protected $model = LabAppointmentsRecord::class;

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
