<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\ReportExportsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ReportExportsRecord> */
final class ReportExportsRecordFactory extends Factory
{
    protected $model = ReportExportsRecord::class;

    public function definition(): array
    {
        return [
            'format' => fake()->word(),
            'status' => 'pending',
            'filters' => ['sample' => true],
            'file_path' => fake()->word(),
            'requested_by' => 1,
            'completed_at' => null,
        ];
    }
}
