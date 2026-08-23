<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\RenewalAttemptsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<RenewalAttemptsRecord> */
final class RenewalAttemptsRecordFactory extends Factory
{
    protected $model = RenewalAttemptsRecord::class;

    public function definition(): array
    {
        return [
            'subscription_id' => 1,
            'period_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'idempotency_key' => fake()->unique()->uuid(),
            'attempt_no' => 1,
        ];
    }
}
