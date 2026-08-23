<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\ApiTokenScopesFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ApiTokenScopesFactory extends Factory
{
    protected $model = ApiTokenScopesFixture::class;
    public function definition(): array
    {
        return [
            'subject_key' => 'demo-' . fake()->unique()->numerify('####'),
            'token_hash' => 'demo-' . fake()->unique()->numerify('####'),
            'expires_at' => now(),
            'consumed_at' => now(),
        ];
    }
}
