<?php

namespace Database\Factories\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\PoisonQueueMessageFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class PoisonQueueMessageFactory extends Factory
{
    protected $model = PoisonQueueMessageFixture::class;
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
