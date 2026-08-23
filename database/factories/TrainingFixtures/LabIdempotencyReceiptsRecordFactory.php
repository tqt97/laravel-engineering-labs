<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabIdempotencyReceiptsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabIdempotencyReceiptsRecord> */
final class LabIdempotencyReceiptsRecordFactory extends Factory
{
    protected $model = LabIdempotencyReceiptsRecord::class;

    public function definition(): array
    {
        return [
            'idempotency_key' => fake()->unique()->uuid(),
            'response_id' => fake()->unique()->uuid(),
            'side_effect_count' => 2,
        ];
    }
}
