<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\ApiKeyRotationFixture;
use Illuminate\Database\Seeder;

final class ApiKeyRotationSeeder extends Seeder
{
    public function run(): void { ApiKeyRotationFixture::factory()->count(3)->create(); }
}
