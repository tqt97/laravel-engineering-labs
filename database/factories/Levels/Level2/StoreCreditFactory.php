<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\StoreCreditFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class StoreCreditFactory extends Factory
{
    protected $model = StoreCreditFixture::class;
    public function definition(): array
    {
        return [
            'account_key' => 'demo-' . fake()->unique()->numerify('####'),
            'delta_minor' => 1,
            'balance_minor' => 1,
            'entry_type' => 'demo-' . fake()->unique()->numerify('####'),
        ];
    }
}
