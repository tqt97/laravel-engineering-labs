<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\GuestCartUserCartFixture;
use Illuminate\Database\Seeder;

final class GuestCartUserCartSeeder extends Seeder
{
    public function run(): void { GuestCartUserCartFixture::factory()->count(3)->create(); }
}
