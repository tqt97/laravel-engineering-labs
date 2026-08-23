<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\ExportJobsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ExportJobsRecord> */
final class ExportJobsRecordFactory extends Factory
{
    protected $model = ExportJobsRecord::class;

    public function definition(): array
    {
        return [
            'public_id' => fake()->unique()->uuid(),
            'status' => 'pending',
            'criteria' => ['sample' => true],
            'parts_count' => 2,
        ];
    }
}
