<?php

namespace Database\Seeders\Levels\Level2;

use App\Models\Fixtures\Levels\Level2\FlashSaleStockFixture;
use Illuminate\Database\Seeder;

final class FlashSaleStockSeeder extends Seeder
{
    public function run(): void { FlashSaleStockFixture::factory()->count(3)->create(); }
}
