<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\CartItemsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CartItemsRecord> */
final class CartItemsRecordFactory extends Factory
{
    protected $model = CartItemsRecord::class;

    public function definition(): array
    {
        return [
            'cart_id' => 1,
            'product_id' => 1,
            'quantity' => 2,
            'unit_price_minor' => 1,
        ];
    }
}
