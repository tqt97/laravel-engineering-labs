<?php

namespace Database\Factories\Domains\Blog;

use App\Models\Fixtures\Domains\Blog\PostRevisionHistoryRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class PostRevisionHistoryRecordFactory extends Factory
{
    protected $model = PostRevisionHistoryRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
