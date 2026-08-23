<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\VirusScanQuarantineFixture;
use Illuminate\Database\Seeder;

final class VirusScanQuarantineSeeder extends Seeder
{
    public function run(): void { VirusScanQuarantineFixture::factory()->count(3)->create(); }
}
