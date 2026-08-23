<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabEditableRecordsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabEditableRecordsRecord> */
final class LabEditableRecordsRecordFactory extends Factory
{
    protected $model = LabEditableRecordsRecord::class;

    public function definition(): array
    {
        return [
            'record_key' => fake()->unique()->uuid(),
            'content' => fake()->word(),
            'version' => 1,
            'updated_by' => 1,
        ];
    }
}
