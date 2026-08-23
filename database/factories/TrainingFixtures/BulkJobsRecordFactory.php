<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\BulkJobsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<BulkJobsRecord> */
final class BulkJobsRecordFactory extends Factory
{
    protected $model = BulkJobsRecord::class;

    public function definition(): array
    {
        return [
            'public_id' => fake()->unique()->uuid(),
            'action' => fake()->word(),
            'status' => 'pending',
            'success_count' => 2,
            'failure_count' => 2,
        ];
    }
}
