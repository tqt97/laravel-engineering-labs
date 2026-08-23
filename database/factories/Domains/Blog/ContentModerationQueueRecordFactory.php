<?php

namespace Database\Factories\Domains\Blog;

use App\Models\Fixtures\Domains\Blog\ContentModerationQueueRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ContentModerationQueueRecordFactory extends Factory
{
    protected $model = ContentModerationQueueRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
