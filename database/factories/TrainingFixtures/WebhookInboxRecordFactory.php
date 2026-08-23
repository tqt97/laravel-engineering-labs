<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\WebhookInboxRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<WebhookInboxRecord> */
final class WebhookInboxRecordFactory extends Factory
{
    protected $model = WebhookInboxRecord::class;

    public function definition(): array
    {
        return [
            'provider' => 'demo-provider',
            'event_id' => fake()->unique()->uuid(),
            'payload_hash' => hash('sha256', fake()->uuid()),
            'payload' => ['sample' => true],
            'status' => 'pending',
            'processed_at' => null,
        ];
    }
}
