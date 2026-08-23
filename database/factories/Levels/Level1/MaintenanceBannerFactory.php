<?php

namespace Database\Factories\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\MaintenanceBannerFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class MaintenanceBannerFactory extends Factory
{
    protected $model = MaintenanceBannerFixture::class;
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
