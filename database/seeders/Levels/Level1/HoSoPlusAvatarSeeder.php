<?php

namespace Database\Seeders\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\HoSoPlusAvatarFixture;
use Illuminate\Database\Seeder;

final class HoSoPlusAvatarSeeder extends Seeder
{
    public function run(): void { HoSoPlusAvatarFixture::factory()->count(3)->create(); }
}
