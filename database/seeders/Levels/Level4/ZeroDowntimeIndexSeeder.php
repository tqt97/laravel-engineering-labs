<?php

namespace Database\Seeders\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\ZeroDowntimeIndexFixture;
use Illuminate\Database\Seeder;

final class ZeroDowntimeIndexSeeder extends Seeder
{
    public function run(): void { ZeroDowntimeIndexFixture::factory()->count(3)->create(); }
}
