<?php

namespace Database\Seeders\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\LockTimeoutFixture;
use Illuminate\Database\Seeder;

final class LockTimeoutSeeder extends Seeder
{
    public function run(): void { LockTimeoutFixture::factory()->count(3)->create(); }
}
