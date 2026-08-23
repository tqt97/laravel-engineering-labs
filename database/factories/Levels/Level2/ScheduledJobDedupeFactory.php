<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\ScheduledJobDedupeFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ScheduledJobDedupeFactory extends Factory
{
    protected $model = ScheduledJobDedupeFixture::class;
    public function definition(): array
    {
        return [
            'job_key' => 'demo-' . fake()->unique()->numerify('####'),
            'status' => 'demo-' . fake()->unique()->numerify('####'),
            'attempts' => 1,
            'available_at' => now(),
        ];
    }
}
