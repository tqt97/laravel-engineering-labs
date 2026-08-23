<?php

namespace Database\Factories\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\WorkflowProcessManagerFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class WorkflowProcessManagerFactory extends Factory
{
    protected $model = WorkflowProcessManagerFixture::class;
    public function definition(): array
    {
        return [
            'business_key' => 'demo-' . fake()->unique()->numerify('####'),
            'status' => 'demo-' . fake()->unique()->numerify('####'),
            'version' => 1,
            'payload' => [],
        ];
    }
}
