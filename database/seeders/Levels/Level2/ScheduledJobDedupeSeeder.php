<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\ScheduledJobDedupeFixture;
use Illuminate\Database\Seeder;

final class ScheduledJobDedupeSeeder extends Seeder
{
    public function run(): void { ScheduledJobDedupeFixture::factory()->count(3)->create(); }
}
