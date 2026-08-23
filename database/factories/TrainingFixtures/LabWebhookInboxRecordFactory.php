<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabWebhookInboxRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabWebhookInboxRecord> */
final class LabWebhookInboxRecordFactory extends Factory
{
    protected $model = LabWebhookInboxRecord::class;

    public function definition(): array
    {
        return [
            'provider' => 'demo-provider',
            'event_id' => fake()->unique()->uuid(),
            'aggregate_key' => fake()->unique()->uuid(),
            'event_version' => 1,
            'status' => 'pending',
            'payload' => ['sample' => true],
        ];
    }
}
