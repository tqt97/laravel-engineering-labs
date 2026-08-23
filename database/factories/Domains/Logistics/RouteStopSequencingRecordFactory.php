<?php

namespace Database\Factories\Domains\Logistics;

use App\Models\Fixtures\Domains\Logistics\RouteStopSequencingRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class RouteStopSequencingRecordFactory extends Factory
{
    protected $model = RouteStopSequencingRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
