<?php

namespace Database\Seeders\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\MaintenanceBannerFixture;
use Illuminate\Database\Seeder;

final class MaintenanceBannerSeeder extends Seeder
{
    public function run(): void { MaintenanceBannerFixture::factory()->count(3)->create(); }
}
