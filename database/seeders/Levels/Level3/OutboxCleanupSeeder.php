<?php

namespace Database\Seeders\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\OutboxCleanupFixture;
use Illuminate\Database\Seeder;

final class OutboxCleanupSeeder extends Seeder
{
    public function run(): void { OutboxCleanupFixture::factory()->count(3)->create(); }
}
