<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\AbandonedCartReminderFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class AbandonedCartReminderFactory extends Factory
{
    protected $model = AbandonedCartReminderFixture::class;
    public function definition(): array
    {
        return [
            'cart_key' => 'demo-' . fake()->unique()->numerify('####'),
            'user_id' => 1,
            'status' => 'demo-' . fake()->unique()->numerify('####'),
            'total_minor' => 1,
        ];
    }
}
