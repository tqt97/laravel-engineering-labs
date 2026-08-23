<?php

namespace Database\Seeders\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\MultiTenantNoisyNeighborFixture;
use Illuminate\Database\Seeder;

final class MultiTenantNoisyNeighborSeeder extends Seeder
{
    public function run(): void { MultiTenantNoisyNeighborFixture::factory()->count(3)->create(); }
}
