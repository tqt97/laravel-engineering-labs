<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\PaymentWebhookEventsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PaymentWebhookEventsRecord> */
final class PaymentWebhookEventsRecordFactory extends Factory
{
    protected $model = PaymentWebhookEventsRecord::class;

    public function definition(): array
    {
        return [
            'provider' => 'demo-provider',
            'provider_event_id' => fake()->unique()->uuid(),
            'payload' => ['sample' => true],
            'processed_at' => null,
        ];
    }
}
