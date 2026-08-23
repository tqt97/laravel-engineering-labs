<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabEmailChangesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabEmailChangesRecord> */
final class LabEmailChangesRecordFactory extends Factory
{
    protected $model = LabEmailChangesRecord::class;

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
