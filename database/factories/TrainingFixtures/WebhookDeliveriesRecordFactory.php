<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\WebhookDeliveriesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<WebhookDeliveriesRecord> */
final class WebhookDeliveriesRecordFactory extends Factory
{
    protected $model = WebhookDeliveriesRecord::class;

    public function definition(): array
    {
        return [
            'delivery_id' => fake()->unique()->uuid(),
            'endpoint' => fake()->word(),
            'event_type' => fake()->word(),
            'payload' => ['sample' => true],
            'status' => 'pending',
            'attempts' => 1,
            'next_attempt_at' => null,
        ];
    }
}
