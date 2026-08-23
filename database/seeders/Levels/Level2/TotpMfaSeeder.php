<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\TotpMfaFixture;
use Illuminate\Database\Seeder;

final class TotpMfaSeeder extends Seeder
{
    public function run(): void { TotpMfaFixture::factory()->count(3)->create(); }
}
