<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\UserOnboardingProgressRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<UserOnboardingProgressRecord> */
final class UserOnboardingProgressRecordFactory extends Factory
{
    protected $model = UserOnboardingProgressRecord::class;

    public function definition(): array
    {
        return [
            'user_id' => 1,
            'current_step' => fake()->word(),
            'completed_steps' => ['sample' => true],
            'payload' => ['sample' => true],
            'completed_at' => null,
        ];
    }
}
