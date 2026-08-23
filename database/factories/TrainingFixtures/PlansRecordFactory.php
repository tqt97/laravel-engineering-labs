<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\PlansRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PlansRecord> */
final class PlansRecordFactory extends Factory
{
    protected $model = PlansRecord::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->uuid(),
            'requests_per_minute' => 1,
            'burst' => 1,
        ];
    }
}
