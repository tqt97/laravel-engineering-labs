<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\OrderSagasRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OrderSagasRecord> */
final class OrderSagasRecordFactory extends Factory
{
    protected $model = OrderSagasRecord::class;

    public function definition(): array
    {
        return [
            'saga_id' => fake()->unique()->uuid(),
            'order_id' => 1,
            'status' => 'pending',
            'current_step' => fake()->word(),
            'context' => ['sample' => true],
        ];
    }
}
