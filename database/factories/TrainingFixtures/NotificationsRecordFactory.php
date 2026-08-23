<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\NotificationsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<NotificationsRecord> */
final class NotificationsRecordFactory extends Factory
{
    protected $model = NotificationsRecord::class;

    public function definition(): array
    {
        return [
            'public_id' => fake()->unique()->uuid(),
            'type' => fake()->word(),
            'recipient_id' => null,
            'payload' => ['sample' => true],
            'status' => 'pending',
        ];
    }
}
