<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\GuestCartUserCartFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class GuestCartUserCartFactory extends Factory
{
    protected $model = GuestCartUserCartFixture::class;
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
