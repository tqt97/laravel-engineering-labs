<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\ImportJobsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ImportJobsRecord> */
final class ImportJobsRecordFactory extends Factory
{
    protected $model = ImportJobsRecord::class;

    public function definition(): array
    {
        return [
            'public_id' => fake()->unique()->uuid(),
            'status' => 'pending',
            'source_path' => fake()->word(),
            'checkpoint' => 1,
            'options' => ['sample' => true],
        ];
    }
}
