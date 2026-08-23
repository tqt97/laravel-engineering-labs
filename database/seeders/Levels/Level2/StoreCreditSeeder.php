<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\StoreCreditFixture;
use Illuminate\Database\Seeder;

final class StoreCreditSeeder extends Seeder
{
    public function run(): void { StoreCreditFixture::factory()->count(3)->create(); }
}
