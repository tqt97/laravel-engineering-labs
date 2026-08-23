<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\ApiTokenScopesFixture;
use Illuminate\Database\Seeder;

final class ApiTokenScopesSeeder extends Seeder
{
    public function run(): void { ApiTokenScopesFixture::factory()->count(3)->create(); }
}
