<?php

namespace Database\Factories\Labs;

use App\Models\Labs\CartRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CartRecord> */
final class CartRecordFactory extends Factory
{
    protected $model = CartRecord::class;

    public function definition(): array
    {
        return [
            'cart_key' => fake()->uuid(),
            'user_id' => 1,
            'status' => 'pending',
            'pricing_version' => 1,
            'expires_at' => now()->addHour(),
            'revalidated_at' => null,
        ];
    }
}
