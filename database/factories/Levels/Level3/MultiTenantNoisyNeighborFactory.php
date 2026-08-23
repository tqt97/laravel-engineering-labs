<?php

namespace Database\Factories\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\MultiTenantNoisyNeighborFixture;
use Illuminate\Database\Eloquent\Factories\Factory;

final class MultiTenantNoisyNeighborFactory extends Factory
{
    protected $model = MultiTenantNoisyNeighborFixture::class;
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
