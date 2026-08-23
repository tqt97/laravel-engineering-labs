<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\NotificationDeliveriesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<NotificationDeliveriesRecord> */
final class NotificationDeliveriesRecordFactory extends Factory
{
    protected $model = NotificationDeliveriesRecord::class;

    public function definition(): array
    {
        return [
            'notification_id' => 1,
            'channel' => 'email',
            'status' => 'pending',
            'idempotency_key' => fake()->unique()->uuid(),
            'attempts' => 1,
            'last_error' => fake()->word(),
            'sent_at' => null,
        ];
    }
}
