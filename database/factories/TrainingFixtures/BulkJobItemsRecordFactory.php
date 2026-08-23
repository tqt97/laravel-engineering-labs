<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\BulkJobItemsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<BulkJobItemsRecord> */
final class BulkJobItemsRecordFactory extends Factory
{
    protected $model = BulkJobItemsRecord::class;

    public function definition(): array
    {
        return [
            'bulk_job_id' => 1,
            'target_id' => fake()->word(),
            'status' => 'pending',
            'error' => fake()->word(),
        ];
    }
}
