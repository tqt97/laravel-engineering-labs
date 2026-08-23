<?php

namespace Database\Seeders\Levels\Level4;

use App\Models\Fixtures\Levels\Level4\SecretRotationPlatformFixture;
use Illuminate\Database\Seeder;

final class SecretRotationPlatformSeeder extends Seeder
{
    public function run(): void { SecretRotationPlatformFixture::factory()->count(3)->create(); }
}
