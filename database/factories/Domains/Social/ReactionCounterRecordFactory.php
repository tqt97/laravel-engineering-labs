<?php

namespace Database\Factories\Domains\Social;

use App\Models\Fixtures\Domains\Social\ReactionCounterRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ReactionCounterRecordFactory extends Factory
{
    protected $model = ReactionCounterRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
