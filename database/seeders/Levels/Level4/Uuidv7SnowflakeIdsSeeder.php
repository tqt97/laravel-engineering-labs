<?php

namespace Database\Seeders\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\Uuidv7SnowflakeIdsFixture;
use Illuminate\Database\Seeder;

final class Uuidv7SnowflakeIdsSeeder extends Seeder
{
    public function run(): void { Uuidv7SnowflakeIdsFixture::factory()->count(3)->create(); }
}
