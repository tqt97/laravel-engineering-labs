<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\FeedItemsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<FeedItemsRecord> */
final class FeedItemsRecordFactory extends Factory
{
    protected $model = FeedItemsRecord::class;

    public function definition(): array
    {
        return [
            'type' => fake()->word(),
            'published_at' => now(),
            'payload' => ['sample' => true],
        ];
    }
}
