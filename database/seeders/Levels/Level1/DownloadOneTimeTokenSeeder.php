<?php

namespace Database\Seeders\Levels\Level1;

use App\Models\Fixtures\Levels\Level1\DownloadOneTimeTokenFixture;
use Illuminate\Database\Seeder;

final class DownloadOneTimeTokenSeeder extends Seeder
{
    public function run(): void { DownloadOneTimeTokenFixture::factory()->count(3)->create(); }
}
