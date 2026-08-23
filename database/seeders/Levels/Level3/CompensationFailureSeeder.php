<?php

namespace Database\Seeders\Levels\Level3;

use App\Models\Fixtures\Levels\Level3\CompensationFailureFixture;
use Illuminate\Database\Seeder;

final class CompensationFailureSeeder extends Seeder
{
    public function run(): void { CompensationFailureFixture::factory()->count(3)->create(); }
}
