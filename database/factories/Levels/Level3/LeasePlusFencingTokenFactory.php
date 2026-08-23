<?php

namespace Database\Factories\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\LeasePlusFencingTokenFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class LeasePlusFencingTokenFactory extends Factory
{
    protected $model = LeasePlusFencingTokenFixture::class;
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
