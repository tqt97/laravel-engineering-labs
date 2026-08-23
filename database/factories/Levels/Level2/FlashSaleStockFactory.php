<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\FlashSaleStockFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class FlashSaleStockFactory extends Factory
{
    protected $model = FlashSaleStockFixture::class;
    public function definition(): array
    {
        return [
            'resource_key' => 'demo-' . fake()->unique()->numerify('####'),
            'quantity' => 1,
            'status' => 'demo-' . fake()->unique()->numerify('####'),
            'expires_at' => now(),
        ];
    }
}
