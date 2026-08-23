<?php

namespace Database\Seeders\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\PoisonQueueMessageFixture;
use Illuminate\Database\Seeder;

final class PoisonQueueMessageSeeder extends Seeder
{
    public function run(): void { PoisonQueueMessageFixture::factory()->count(3)->create(); }
}
