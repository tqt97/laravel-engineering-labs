<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\OrderTransitionsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OrderTransitionsRecord> */
final class OrderTransitionsRecordFactory extends Factory
{
    protected $model = OrderTransitionsRecord::class;

    public function definition(): array
    {
        return [
            'workflow_order_id' => 1,
            'from_state' => fake()->word(),
            'to_state' => fake()->word(),
            'reason' => fake()->word(),
            'created_at' => now(),
        ];
    }
}
