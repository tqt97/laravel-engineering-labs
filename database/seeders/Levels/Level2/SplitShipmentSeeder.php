<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\SplitShipmentFixture;
use Illuminate\Database\Seeder;

final class SplitShipmentSeeder extends Seeder
{
    public function run(): void { SplitShipmentFixture::factory()->count(3)->create(); }
}
