<?php

namespace Database\Seeders\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\CdnSignedUrlRotationFixture;
use Illuminate\Database\Seeder;

final class CdnSignedUrlRotationSeeder extends Seeder
{
    public function run(): void { CdnSignedUrlRotationFixture::factory()->count(3)->create(); }
}
