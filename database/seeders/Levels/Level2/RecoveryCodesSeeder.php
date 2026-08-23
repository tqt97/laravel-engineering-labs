<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\RecoveryCodesFixture;
use Illuminate\Database\Seeder;

final class RecoveryCodesSeeder extends Seeder
{
    public function run(): void { RecoveryCodesFixture::factory()->count(3)->create(); }
}
