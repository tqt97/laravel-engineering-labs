<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\StockAlertStatesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<StockAlertStatesRecord> */
final class StockAlertStatesRecordFactory extends Factory
{
    protected $model = StockAlertStatesRecord::class;

    public function definition(): array
    {
        return [
            'product_id' => 1,
            'threshold' => 1,
            'below_threshold' => false,
            'last_alerted_at' => null,
        ];
    }
}
