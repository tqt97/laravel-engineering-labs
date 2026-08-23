<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabImportRowsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabImportRowsRecord> */
final class LabImportRowsRecordFactory extends Factory
{
    protected $model = LabImportRowsRecord::class;

    public function definition(): array
    {
        return [
            'batch_id' => fake()->unique()->uuid(),
            'row_number' => 1,
            'validation_status' => 'pending',
            'normalized_payload' => ['sample' => true],
            'errors' => ['sample' => true],
        ];
    }
}
