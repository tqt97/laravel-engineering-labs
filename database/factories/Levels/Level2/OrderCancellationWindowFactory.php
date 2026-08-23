<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\OrderCancellationWindowFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class OrderCancellationWindowFactory extends Factory
{
    protected $model = OrderCancellationWindowFixture::class;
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
