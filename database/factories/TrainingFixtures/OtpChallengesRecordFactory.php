<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\OtpChallengesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OtpChallengesRecord> */
final class OtpChallengesRecordFactory extends Factory
{
    protected $model = OtpChallengesRecord::class;

    public function definition(): array
    {
        return [
            'public_id' => fake()->unique()->uuid(),
            'purpose' => fake()->word(),
            'destination_hash' => hash('sha256', fake()->uuid()),
            'code_hash' => hash('sha256', fake()->uuid()),
            'attempts' => 1,
            'max_attempts' => 1,
            'expires_at' => now()->addHour(),
            'consumed_at' => null,
        ];
    }
}
