<?php

namespace Database\Factories\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\Uuidv7SnowflakeIdsFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class Uuidv7SnowflakeIdsFactory extends Factory
{
    protected $model = Uuidv7SnowflakeIdsFixture::class;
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
