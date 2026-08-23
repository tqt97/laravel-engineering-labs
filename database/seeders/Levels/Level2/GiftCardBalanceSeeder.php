<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\GiftCardBalanceFixture;
use Illuminate\Database\Seeder;

final class GiftCardBalanceSeeder extends Seeder
{
    public function run(): void { GiftCardBalanceFixture::factory()->count(3)->create(); }
}
