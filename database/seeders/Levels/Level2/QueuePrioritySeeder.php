<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\QueuePriorityFixture;
use Illuminate\Database\Seeder;

final class QueuePrioritySeeder extends Seeder
{
    public function run(): void { QueuePriorityFixture::factory()->count(3)->create(); }
}
