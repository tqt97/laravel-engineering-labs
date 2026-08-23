<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\FeatureFlagsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<FeatureFlagsRecord> */
final class FeatureFlagsRecordFactory extends Factory
{
    protected $model = FeatureFlagsRecord::class;

    public function definition(): array
    {
        return [
            'key' => fake()->unique()->uuid(),
            'enabled' => false,
            'rollout_percentage' => 1,
            'rules' => ['sample' => true],
        ];
    }
}
