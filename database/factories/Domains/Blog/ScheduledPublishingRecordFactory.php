<?php

namespace Database\Factories\Domains\Blog;

use App\Models\Fixtures\Domains\Blog\ScheduledPublishingRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ScheduledPublishingRecordFactory extends Factory
{
    protected $model = ScheduledPublishingRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
