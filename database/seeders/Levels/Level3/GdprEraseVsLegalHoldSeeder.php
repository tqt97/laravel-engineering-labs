<?php

namespace Database\Seeders\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\GdprEraseVsLegalHoldFixture;
use Illuminate\Database\Seeder;

final class GdprEraseVsLegalHoldSeeder extends Seeder
{
    public function run(): void { GdprEraseVsLegalHoldFixture::factory()->count(3)->create(); }
}
