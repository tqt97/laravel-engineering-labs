<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\CommentModerationFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class CommentModerationFactory extends Factory
{
    protected $model = CommentModerationFixture::class;
    public function definition(): array
    {
        return [
            'content_key' => 'demo-' . fake()->unique()->numerify('####'),
            'status' => 'demo-' . fake()->unique()->numerify('####'),
            'version' => 1,
            'metadata' => [],
        ];
    }
}
