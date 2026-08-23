<?php

namespace Database\Factories\Domains\Media;

use App\Models\Fixtures\Domains\Media\PlaybackProgressRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class PlaybackProgressRecordFactory extends Factory
{
    protected $model = PlaybackProgressRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
