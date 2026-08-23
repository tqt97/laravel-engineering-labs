<?php

namespace Database\Factories\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\CategoryTreeFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class CategoryTreeFactory extends Factory
{
    protected $model = CategoryTreeFixture::class;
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
