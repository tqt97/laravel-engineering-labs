<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\UserPlanSubscriptionsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<UserPlanSubscriptionsRecord> */
final class UserPlanSubscriptionsRecordFactory extends Factory
{
    protected $model = UserPlanSubscriptionsRecord::class;

    public function definition(): array
    {
        return [
            'user_id' => 1,
            'plan_id' => 1,
            'starts_at' => now(),
            'ends_at' => null,
        ];
    }
}
