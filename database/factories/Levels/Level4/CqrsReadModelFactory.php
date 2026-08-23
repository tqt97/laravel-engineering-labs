<?php

namespace Database\Factories\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\CqrsReadModelFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class CqrsReadModelFactory extends Factory
{
    protected $model = CqrsReadModelFixture::class;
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
