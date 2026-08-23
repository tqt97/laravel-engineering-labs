<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\RetentionRunsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<RetentionRunsRecord> */
final class RetentionRunsRecordFactory extends Factory
{
    protected $model = RetentionRunsRecord::class;

    public function definition(): array
    {
        return [
            'run_id' => fake()->unique()->uuid(),
            'purged_count' => 2,
        ];
    }
}
