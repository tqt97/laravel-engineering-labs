<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\NumberedOrdersRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<NumberedOrdersRecord> */
final class NumberedOrdersRecordFactory extends Factory
{
    protected $model = NumberedOrdersRecord::class;

    public function definition(): array
    {
        return [
            'order_number' => fake()->word(),
            'sequence_scope' => fake()->word(),
            'sequence_value' => 1,
        ];
    }
}
