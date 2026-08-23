<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\UserSessionsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<UserSessionsRecord> */
final class UserSessionsRecordFactory extends Factory
{
    protected $model = UserSessionsRecord::class;

    public function definition(): array
    {
        return [
            'user_device_id' => 1,
            'session_hash' => hash('sha256', fake()->uuid()),
            'expires_at' => now()->addHour(),
            'revoked_at' => null,
        ];
    }
}
