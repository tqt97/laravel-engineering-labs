<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\ImageProcessingJobsFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ImageProcessingJobsFactory extends Factory
{
    protected $model = ImageProcessingJobsFixture::class;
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
