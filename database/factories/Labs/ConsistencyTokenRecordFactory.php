<?php

namespace Database\Factories\Labs;

use App\Models\Labs\ConsistencyTokenRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ConsistencyTokenRecord> */
final class ConsistencyTokenRecordFactory extends Factory
{
    protected $model = ConsistencyTokenRecord::class;

    public function definition(): array
    {
        return [
            'session_key' => fake()->unique()->uuid(),
            'user_id' => 1,
            'resource_key' => fake()->unique()->uuid(),
            'write_version' => 1,
            'sticky_until' => now()->addHour(),
        ];
    }
}
