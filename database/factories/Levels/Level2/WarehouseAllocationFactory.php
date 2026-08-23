<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\WarehouseAllocationFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class WarehouseAllocationFactory extends Factory
{
    protected $model = WarehouseAllocationFixture::class;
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
