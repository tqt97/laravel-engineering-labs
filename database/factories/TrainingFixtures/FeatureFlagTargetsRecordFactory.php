<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\FeatureFlagTargetsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<FeatureFlagTargetsRecord> */
final class FeatureFlagTargetsRecordFactory extends Factory
{
    protected $model = FeatureFlagTargetsRecord::class;

    public function definition(): array
    {
        return [
            'feature_flag_id' => 1,
            'target_type' => fake()->word(),
            'target_key' => fake()->unique()->uuid(),
            'enabled' => false,
        ];
    }
}
