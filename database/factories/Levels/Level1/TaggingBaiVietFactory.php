<?php

namespace Database\Factories\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\TaggingBaiVietFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class TaggingBaiVietFactory extends Factory
{
    protected $model = TaggingBaiVietFixture::class;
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
