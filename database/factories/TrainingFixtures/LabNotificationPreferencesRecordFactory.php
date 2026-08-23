<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabNotificationPreferencesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabNotificationPreferencesRecord> */
final class LabNotificationPreferencesRecordFactory extends Factory
{
    protected $model = LabNotificationPreferencesRecord::class;

    public function definition(): array
    {
        return [
            'scope_type' => fake()->word(),
            'scope_key' => fake()->unique()->uuid(),
            'event_key' => fake()->unique()->uuid(),
            'channel' => 'email',
            'decision' => 'pending',
        ];
    }
}
