<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabConsistencyTokensRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabConsistencyTokensRecord> */
final class LabConsistencyTokensRecordFactory extends Factory
{
    protected $model = LabConsistencyTokensRecord::class;

    public function definition(): array
    {
        return [
            'session_key' => fake()->unique()->uuid(),
            'user_id' => null,
            'resource_key' => fake()->unique()->uuid(),
            'write_version' => 1,
            'sticky_until' => now()->addHour(),
        ];
    }
}
