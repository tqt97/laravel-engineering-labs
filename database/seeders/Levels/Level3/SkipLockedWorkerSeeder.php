<?php

namespace Database\Seeders\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\SkipLockedWorkerFixture;
use Illuminate\Database\Seeder;

final class SkipLockedWorkerSeeder extends Seeder
{
    public function run(): void { SkipLockedWorkerFixture::factory()->count(3)->create(); }
}
