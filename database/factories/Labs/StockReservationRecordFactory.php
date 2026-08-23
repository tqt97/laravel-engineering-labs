<?php

namespace Database\Factories\Labs;

use App\Models\Labs\StockReservationRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<StockReservationRecord> */
final class StockReservationRecordFactory extends Factory
{
    protected $model = StockReservationRecord::class;

    public function definition(): array
    {
        return [
            'reservation_key' => fake()->unique()->uuid(),
            'sku' => 'SKU-DEMO-'.fake()->unique()->numerify('####'),
            'quantity' => 2,
            'status' => 'pending',
            'expires_at' => now()->addHour(),
            'released_at' => null,
        ];
    }
}
