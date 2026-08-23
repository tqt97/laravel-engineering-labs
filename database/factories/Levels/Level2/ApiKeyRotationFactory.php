<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\ApiKeyRotationFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ApiKeyRotationFactory extends Factory
{
    protected $model = ApiKeyRotationFixture::class;
    public function definition(): array
    {
        return [
            'key_id' => 'demo-' . fake()->unique()->numerify('####'),
            'version' => 1,
            'status' => 'demo-' . fake()->unique()->numerify('####'),
            'valid_until' => now(),
        ];
    }
}
