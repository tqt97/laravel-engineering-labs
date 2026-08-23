<?php

namespace Database\Factories\Labs;

use App\Models\Labs\EmailDeliveryRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EmailDeliveryRecord> */
final class EmailDeliveryRecordFactory extends Factory
{
    protected $model = EmailDeliveryRecord::class;

    public function definition(): array
    {
        return [
            'delivery_key' => fake()->unique()->uuid(),
            'recipient' => fake()->safeEmail(),
            'template_key' => 'welcome',
            'status' => 'pending',
            'provider_message_id' => fake()->word(),
            'attempts' => 0,
        ];
    }
}
