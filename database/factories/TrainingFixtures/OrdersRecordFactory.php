<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\OrdersRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OrdersRecord> */
final class OrdersRecordFactory extends Factory
{
    protected $model = OrdersRecord::class;

    public function definition(): array
    {
        return [
            'user_id' => 1,
            'status' => 'pending',
            'currency' => 'VND',
            'subtotal_minor' => 2,
            'discount_minor' => 2,
            'total_minor' => 2,
        ];
    }
}
