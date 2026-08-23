<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\EmailVerificationTokensRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EmailVerificationTokensRecord> */
final class EmailVerificationTokensRecordFactory extends Factory
{
    protected $model = EmailVerificationTokensRecord::class;

    public function definition(): array
    {
        return [
            'user_id' => 1,
            'token_hash' => hash('sha256', fake()->uuid()),
            'expires_at' => now()->addHour(),
            'consumed_at' => null,
            'last_sent_at' => null,
        ];
    }
}
