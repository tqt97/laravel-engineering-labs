<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\RetainedRecordsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<RetainedRecordsRecord> */
final class RetainedRecordsRecordFactory extends Factory
{
    protected $model = RetainedRecordsRecord::class;

    public function definition(): array
    {
        return [
            'record_type' => fake()->word(),
            'payload' => ['sample' => true],
            'legal_hold' => false,
            'retain_until' => now()->addHour(),
            'purged_at' => null,
        ];
    }
}
