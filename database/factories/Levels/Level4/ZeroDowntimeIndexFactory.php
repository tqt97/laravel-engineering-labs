<?php

namespace Database\Factories\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\ZeroDowntimeIndexFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ZeroDowntimeIndexFactory extends Factory
{
    protected $model = ZeroDowntimeIndexFixture::class;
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
