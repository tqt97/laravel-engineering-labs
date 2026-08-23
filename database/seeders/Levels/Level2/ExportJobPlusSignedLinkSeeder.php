<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\ExportJobPlusSignedLinkFixture;
use Illuminate\Database\Seeder;

final class ExportJobPlusSignedLinkSeeder extends Seeder
{
    public function run(): void { ExportJobPlusSignedLinkFixture::factory()->count(3)->create(); }
}
