<?php

namespace Database\Seeders\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\TamperEvidentAuditFixture;
use Illuminate\Database\Seeder;

final class TamperEvidentAuditSeeder extends Seeder
{
    public function run(): void { TamperEvidentAuditFixture::factory()->count(3)->create(); }
}
