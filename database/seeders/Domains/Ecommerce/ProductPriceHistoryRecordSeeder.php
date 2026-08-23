<?php

namespace Database\Seeders\Domains\Ecommerce;

use App\Models\Fixtures\Domains\Ecommerce\ProductPriceHistoryRecord;
use Illuminate\Database\Seeder;

final class ProductPriceHistoryRecordSeeder extends Seeder
{
    public function run(): void { ProductPriceHistoryRecord::factory()->count(3)->create(); }
}
