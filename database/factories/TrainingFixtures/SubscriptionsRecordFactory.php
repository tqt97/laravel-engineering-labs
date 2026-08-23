<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\SubscriptionsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SubscriptionsRecord> */
final class SubscriptionsRecordFactory extends Factory
{
    protected $model = SubscriptionsRecord::class;

    public function definition(): array
    {
        return [
            'user_id' => 1,
            'status' => 'pending',
            'plan_code' => fake()->unique()->uuid(),
            'current_period_end' => now(),
        ];
    }
}
