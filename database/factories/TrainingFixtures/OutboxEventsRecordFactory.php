<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\OutboxEventsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OutboxEventsRecord> */
final class OutboxEventsRecordFactory extends Factory
{
    protected $model = OutboxEventsRecord::class;

    public function definition(): array
    {
        return [
            'event_id' => fake()->unique()->uuid(),
            'aggregate_type' => fake()->word(),
            'aggregate_id' => fake()->word(),
            'event_type' => fake()->word(),
            'payload' => ['sample' => true],
            'published_at' => null,
        ];
    }
}
