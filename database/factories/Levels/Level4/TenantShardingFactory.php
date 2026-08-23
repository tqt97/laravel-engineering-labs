<?php

namespace Database\Factories\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\TenantShardingFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class TenantShardingFactory extends Factory
{
    protected $model = TenantShardingFixture::class;
    public function definition(): array
    {
        return [
            'tenant_key' => 'demo-' . fake()->unique()->numerify('####'),
            'routing_key' => 'demo-' . fake()->unique()->numerify('####'),
            'status' => 'demo-' . fake()->unique()->numerify('####'),
            'version' => 1,
        ];
    }
}
