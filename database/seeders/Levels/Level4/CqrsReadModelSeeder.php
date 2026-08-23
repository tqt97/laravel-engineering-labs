<?php

namespace Database\Seeders\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\CqrsReadModelFixture;
use Illuminate\Database\Seeder;

final class CqrsReadModelSeeder extends Seeder
{
    public function run(): void { CqrsReadModelFixture::factory()->count(3)->create(); }
}
