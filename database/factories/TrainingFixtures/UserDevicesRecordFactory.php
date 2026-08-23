<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\UserDevicesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<UserDevicesRecord> */
final class UserDevicesRecordFactory extends Factory
{
    protected $model = UserDevicesRecord::class;

    public function definition(): array
    {
        return [
            'user_id' => 1,
            'device_id' => fake()->unique()->uuid(),
            'label' => fake()->word(),
            'last_seen_at' => null,
            'revoked_at' => null,
        ];
    }
}
