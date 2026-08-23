<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabSearchOutboxRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabSearchOutboxRecord> */
final class LabSearchOutboxRecordFactory extends Factory
{
    protected $model = LabSearchOutboxRecord::class;

    public function definition(): array
    {
        return [
            'event_id' => fake()->unique()->uuid(),
            'aggregate_key' => fake()->unique()->uuid(),
            'aggregate_version' => 1,
            'event_type' => fake()->word(),
            'payload' => ['sample' => true],
            'published_at' => null,
        ];
    }
}
