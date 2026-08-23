<?php

namespace Database\Factories\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\DraftPublishBaiVietFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class DraftPublishBaiVietFactory extends Factory
{
    protected $model = DraftPublishBaiVietFixture::class;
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
