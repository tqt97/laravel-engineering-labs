<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\ExportJobPlusSignedLinkFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ExportJobPlusSignedLinkFactory extends Factory
{
    protected $model = ExportJobPlusSignedLinkFixture::class;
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
