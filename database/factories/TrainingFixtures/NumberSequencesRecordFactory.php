<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\NumberSequencesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<NumberSequencesRecord> */
final class NumberSequencesRecordFactory extends Factory
{
    protected $model = NumberSequencesRecord::class;

    public function definition(): array
    {
        return [
            'scope' => fake()->word(),
            'next_value' => 1,
        ];
    }
}
