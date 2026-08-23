<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\ReturnRefundWorkflowFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ReturnRefundWorkflowFactory extends Factory
{
    protected $model = ReturnRefundWorkflowFixture::class;
    public function definition(): array
    {
        return [
            'reference' => 'demo-' . fake()->unique()->numerify('####'),
            'status' => 'demo-' . fake()->unique()->numerify('####'),
            'amount_minor' => 1,
            'currency' => 'demo-' . fake()->unique()->numerify('####'),
        ];
    }
}
