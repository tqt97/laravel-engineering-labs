<?php

namespace Database\Factories\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\OutboxCleanupFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class OutboxCleanupFactory extends Factory
{
    protected $model = OutboxCleanupFixture::class;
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
