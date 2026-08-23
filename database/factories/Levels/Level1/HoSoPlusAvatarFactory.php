<?php

namespace Database\Factories\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\HoSoPlusAvatarFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class HoSoPlusAvatarFactory extends Factory
{
    protected $model = HoSoPlusAvatarFixture::class;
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
