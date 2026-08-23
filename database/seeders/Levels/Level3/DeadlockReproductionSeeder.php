<?php

namespace Database\Seeders\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\DeadlockReproductionFixture;
use Illuminate\Database\Seeder;

final class DeadlockReproductionSeeder extends Seeder
{
    public function run(): void { DeadlockReproductionFixture::factory()->count(3)->create(); }
}
