<?php

namespace Database\Seeders\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\TenantShardingFixture;
use Illuminate\Database\Seeder;

final class TenantShardingSeeder extends Seeder
{
    public function run(): void { TenantShardingFixture::factory()->count(3)->create(); }
}
