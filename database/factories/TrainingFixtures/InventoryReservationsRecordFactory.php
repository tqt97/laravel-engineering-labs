<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\InventoryReservationsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<InventoryReservationsRecord> */
final class InventoryReservationsRecordFactory extends Factory
{
    protected $model = InventoryReservationsRecord::class;

    public function definition(): array
    {
        return [
            'public_id' => fake()->unique()->uuid(),
            'inventory_stock_id' => 1,
            'order_id' => 1,
            'quantity' => 2,
            'status' => 'pending',
            'expires_at' => null,
        ];
    }
}
