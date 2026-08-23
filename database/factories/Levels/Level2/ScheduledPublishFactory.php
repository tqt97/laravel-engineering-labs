<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\ScheduledPublishFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ScheduledPublishFactory extends Factory
{
    protected $model = ScheduledPublishFixture::class;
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
