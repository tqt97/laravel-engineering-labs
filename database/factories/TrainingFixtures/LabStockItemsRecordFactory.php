<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabStockItemsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabStockItemsRecord> */
final class LabStockItemsRecordFactory extends Factory
{
    protected $model = LabStockItemsRecord::class;

    public function definition(): array
    {
        return [
            'sku' => fake()->word(),
            'available' => 1,
            'version' => 1,
        ];
    }
}
