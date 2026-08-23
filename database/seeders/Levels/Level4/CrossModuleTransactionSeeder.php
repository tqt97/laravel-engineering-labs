<?php

namespace Database\Seeders\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\CrossModuleTransactionFixture;
use Illuminate\Database\Seeder;

final class CrossModuleTransactionSeeder extends Seeder
{
    public function run(): void { CrossModuleTransactionFixture::factory()->count(3)->create(); }
}
