<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\OrderItemsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OrderItemsRecord> */
final class OrderItemsRecordFactory extends Factory
{
    protected $model = OrderItemsRecord::class;

    public function definition(): array
    {
        return [
            'order_id' => 1,
            'product_id' => 1,
            'quantity' => 2,
            'unit_price_minor' => 1,
        ];
    }
}
