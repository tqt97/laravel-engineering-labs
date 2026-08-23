<?php

namespace Database\Seeders\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\LeasePlusFencingTokenFixture;
use Illuminate\Database\Seeder;

final class LeasePlusFencingTokenSeeder extends Seeder
{
    public function run(): void { LeasePlusFencingTokenFixture::factory()->count(3)->create(); }
}
