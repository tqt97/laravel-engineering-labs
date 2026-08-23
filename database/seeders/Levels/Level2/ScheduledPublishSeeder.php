<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\ScheduledPublishFixture;
use Illuminate\Database\Seeder;

final class ScheduledPublishSeeder extends Seeder
{
    public function run(): void { ScheduledPublishFixture::factory()->count(3)->create(); }
}
