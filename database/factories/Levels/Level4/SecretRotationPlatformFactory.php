<?php

namespace Database\Factories\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\SecretRotationPlatformFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class SecretRotationPlatformFactory extends Factory
{
    protected $model = SecretRotationPlatformFixture::class;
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
