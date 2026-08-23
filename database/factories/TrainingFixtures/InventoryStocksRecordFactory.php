<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\InventoryStocksRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<InventoryStocksRecord> */
final class InventoryStocksRecordFactory extends Factory
{
    protected $model = InventoryStocksRecord::class;

    public function definition(): array
    {
        return [
            'product_id' => 1,
            'on_hand' => 1,
            'reserved' => 1,
            'version' => 1,
        ];
    }
}
