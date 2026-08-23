<?php

namespace Database\Factories\Domains\Blog;

use App\Models\Fixtures\Domains\Blog\CommentThreadingRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class CommentThreadingRecordFactory extends Factory
{
    protected $model = CommentThreadingRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
