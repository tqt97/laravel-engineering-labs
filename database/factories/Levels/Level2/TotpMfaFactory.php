<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\TotpMfaFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class TotpMfaFactory extends Factory
{
    protected $model = TotpMfaFixture::class;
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
