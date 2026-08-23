<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\MagicLinkLoginFixture;
use Illuminate\Database\Seeder;

final class MagicLinkLoginSeeder extends Seeder
{
    public function run(): void { MagicLinkLoginFixture::factory()->count(3)->create(); }
}
