<?php

namespace Database\Factories\Labs;

use App\Models\Labs\InventoryTransferRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<InventoryTransferRecord> */
final class InventoryTransferRecordFactory extends Factory
{
    protected $model = InventoryTransferRecord::class;

    public function definition(): array
    {
        return [
            'transfer_key' => fake()->uuid(),
            'sku' => 'SKU-DEMO-'.fake()->unique()->numerify('####'),
            'source_warehouse' => 'WH-'.fake()->unique()->numerify('##'),
            'destination_warehouse' => 'WH-'.fake()->unique()->numerify('##'),
            'quantity' => 2,
            'status' => 'pending',
            'version' => 1,
        ];
    }
}
