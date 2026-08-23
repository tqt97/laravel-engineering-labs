<?php

namespace Database\Seeders\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\ReferralCodeFixture;
use Illuminate\Database\Seeder;

final class ReferralCodeSeeder extends Seeder
{
    public function run(): void { ReferralCodeFixture::factory()->count(3)->create(); }
}
