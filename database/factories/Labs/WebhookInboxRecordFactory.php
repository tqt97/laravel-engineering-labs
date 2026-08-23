<?php

namespace Database\Factories\Labs;

use App\Models\Labs\WebhookInboxRecord;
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
            'aggregate_key' => fake()->unique()->uuid(),
            'event_version' => 1,
            'status' => 'pending',
            'payload' => ['sample' => true],
        ];
    }
}
