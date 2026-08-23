<?php

namespace Database\Factories\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\SoIaChiFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class SoIaChiFactory extends Factory
{
    protected $model = SoIaChiFixture::class;
    public function definition(): array
    {
        return [
            'business_key' => 'demo-' . fake()->unique()->numerify('####'),
            'status' => 'demo-' . fake()->unique()->numerify('####'),
            'version' => 1,
            'payload' => [],
        ];
    }
}
