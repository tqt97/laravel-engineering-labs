<?php

namespace Database\Factories\Labs;

use App\Models\Labs\IdempotencyRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<IdempotencyRecord> */
final class IdempotencyRecordFactory extends Factory
{
    protected $model = IdempotencyRecord::class;

    public function definition(): array
    {
        return [
            'scope' => 'default',
            'idempotency_key' => fake()->unique()->uuid(),
            'request_hash' => hash('sha256', fake()->uuid()),
            'status' => 'pending',
            'response_code' => 200,
            'response_body' => ['sample' => true],
        ];
    }
}
