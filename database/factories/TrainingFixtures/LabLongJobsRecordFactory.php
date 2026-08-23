<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabLongJobsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabLongJobsRecord> */
final class LabLongJobsRecordFactory extends Factory
{
    protected $model = LabLongJobsRecord::class;

    public function definition(): array
    {
        return [
            'job_key' => fake()->unique()->uuid(),
            'type' => fake()->word(),
            'status' => 'pending',
            'total_units' => 2,
            'processed_units' => 1,
            'checkpoint' => 1,
            'finished_at' => null,
        ];
    }
}
