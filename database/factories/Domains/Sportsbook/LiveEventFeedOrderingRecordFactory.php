<?php

namespace Database\Factories\Domains\Sportsbook;

use App\Models\Fixtures\Domains\Sportsbook\LiveEventFeedOrderingRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class LiveEventFeedOrderingRecordFactory extends Factory
{
    protected $model = LiveEventFeedOrderingRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
