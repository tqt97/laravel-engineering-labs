<?php

namespace Database\Factories\Labs;

use App\Models\Labs\FailureIdempotencyReceiptRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<FailureIdempotencyReceiptRecord> */
final class FailureIdempotencyReceiptRecordFactory extends Factory
{
    protected $model = FailureIdempotencyReceiptRecord::class;

    public function definition(): array
    {
        return [
            'idempotency_key' => fake()->unique()->uuid(),
            'response_id' => fake()->uuid(),
            'side_effect_count' => 1,
        ];
    }
}
