<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabInventoryTransfersRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabInventoryTransfersRecord> */
final class LabInventoryTransfersRecordFactory extends Factory
{
    protected $model = LabInventoryTransfersRecord::class;

    public function definition(): array
    {
        return [
            'transfer_key' => fake()->unique()->uuid(),
            'sku' => fake()->word(),
            'source_warehouse' => fake()->word(),
            'destination_warehouse' => fake()->word(),
            'quantity' => 2,
            'status' => 'pending',
            'version' => 1,
        ];
    }
}
