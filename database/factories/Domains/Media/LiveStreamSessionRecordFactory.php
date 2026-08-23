<?php

namespace Database\Factories\Domains\Media;

use App\Models\Fixtures\Domains\Media\LiveStreamSessionRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class LiveStreamSessionRecordFactory extends Factory
{
    protected $model = LiveStreamSessionRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
