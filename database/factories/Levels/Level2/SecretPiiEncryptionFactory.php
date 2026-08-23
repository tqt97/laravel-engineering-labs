<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\SecretPiiEncryptionFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class SecretPiiEncryptionFactory extends Factory
{
    protected $model = SecretPiiEncryptionFixture::class;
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
