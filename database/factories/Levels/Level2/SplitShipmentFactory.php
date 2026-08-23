<?php

namespace Database\Factories\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\SplitShipmentFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class SplitShipmentFactory extends Factory
{
    protected $model = SplitShipmentFixture::class;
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
