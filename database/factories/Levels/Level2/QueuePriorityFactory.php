<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\QueuePriorityFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class QueuePriorityFactory extends Factory
{
    protected $model = QueuePriorityFixture::class;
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
