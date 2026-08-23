<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\LoyaltyPointsFixture;
use Illuminate\Database\Seeder;

final class LoyaltyPointsSeeder extends Seeder
{
    public function run(): void { LoyaltyPointsFixture::factory()->count(3)->create(); }
}
