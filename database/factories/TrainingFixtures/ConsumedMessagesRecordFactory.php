<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\ConsumedMessagesRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ConsumedMessagesRecord> */
final class ConsumedMessagesRecordFactory extends Factory
{
    protected $model = ConsumedMessagesRecord::class;

    public function definition(): array
    {
        return [
            'message_id' => fake()->unique()->uuid(),
            'consumer' => fake()->word(),
            'consumed_at' => now(),
        ];
    }
}
