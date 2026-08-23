<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabEmailDeliveriesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabEmailDeliveriesRecord> */
final class LabEmailDeliveriesRecordFactory extends Factory
{
    protected $model = LabEmailDeliveriesRecord::class;

    public function definition(): array
    {
        return [
            'delivery_key' => fake()->unique()->uuid(),
            'recipient' => fake()->safeEmail(),
            'template_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'provider_message_id' => null,
            'attempts' => 1,
        ];
    }
}
