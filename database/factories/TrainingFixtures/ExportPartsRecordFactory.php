<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\ExportPartsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ExportPartsRecord> */
final class ExportPartsRecordFactory extends Factory
{
    protected $model = ExportPartsRecord::class;

    public function definition(): array
    {
        return [
            'export_job_id' => 1,
            'part_no' => 1,
            'path' => fake()->word(),
            'rows_count' => 2,
            'status' => 'pending',
        ];
    }
}
