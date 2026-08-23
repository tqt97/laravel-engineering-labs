<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabStockReservationsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabStockReservationsRecord> */
final class LabStockReservationsRecordFactory extends Factory
{
    protected $model = LabStockReservationsRecord::class;

    public function definition(): array
    {
        return [
            'reservation_key' => fake()->unique()->uuid(),
            'sku' => fake()->word(),
            'quantity' => 2,
            'status' => 'pending',
            'expires_at' => now()->addHour(),
            'released_at' => null,
        ];
    }
}
