<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabIdempotencyRecordsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabIdempotencyRecordsRecord> */
final class LabIdempotencyRecordsRecordFactory extends Factory
{
    protected $model = LabIdempotencyRecordsRecord::class;

    public function definition(): array
    {
        return [
            'scope' => fake()->word(),
            'idempotency_key' => fake()->unique()->uuid(),
            'request_hash' => hash('sha256', fake()->uuid()),
            'status' => 'pending',
            'response_code' => 1,
            'response_body' => ['sample' => true],
        ];
    }
}
