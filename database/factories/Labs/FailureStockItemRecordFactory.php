<?php

namespace Database\Factories\Labs;

use App\Models\Labs\FailureStockItemRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<FailureStockItemRecord> */
final class FailureStockItemRecordFactory extends Factory
{
    protected $model = FailureStockItemRecord::class;

    public function definition(): array
    {
        return [
            'sku' => 'SKU-DEMO-'.fake()->unique()->numerify('####'),
            'available' => 1,
            'version' => 1,
        ];
    }
}
