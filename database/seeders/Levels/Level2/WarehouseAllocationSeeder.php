<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\WarehouseAllocationFixture;
use Illuminate\Database\Seeder;

final class WarehouseAllocationSeeder extends Seeder
{
    public function run(): void { WarehouseAllocationFixture::factory()->count(3)->create(); }
}
