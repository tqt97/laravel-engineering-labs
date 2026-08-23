<?php

namespace Database\Factories\Labs;

use App\Models\Labs\EmailChangeRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EmailChangeRecord> */
final class EmailChangeRecordFactory extends Factory
{
    protected $model = EmailChangeRecord::class;

    public function definition(): array
    {
        return [
            'user_id' => 1,
            'new_email' => fake()->safeEmail(),
            'token_hash' => hash('sha256', fake()->uuid()),
            'expires_at' => now()->addHour(),
            'verified_at' => null,
            'applied_at' => null,
        ];
    }
}
