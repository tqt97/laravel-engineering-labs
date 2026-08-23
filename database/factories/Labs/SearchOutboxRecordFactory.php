<?php

namespace Database\Factories\Labs;

use App\Models\Labs\SearchOutboxRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SearchOutboxRecord> */
final class SearchOutboxRecordFactory extends Factory
{
    protected $model = SearchOutboxRecord::class;

    public function definition(): array
    {
        return [
            'event_id' => fake()->uuid(),
            'aggregate_key' => fake()->unique()->uuid(),
            'aggregate_version' => 1,
            'event_type' => 'updated',
            'payload' => ['sample' => true],
            'published_at' => null,
        ];
    }
}
