<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\PromotionsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PromotionsRecord> */
final class PromotionsRecordFactory extends Factory
{
    protected $model = PromotionsRecord::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->uuid(),
            'type' => fake()->word(),
            'value_minor' => 1,
            'percentage_bps' => 1,
            'starts_at' => null,
            'ends_at' => null,
            'active' => false,
        ];
    }
}
