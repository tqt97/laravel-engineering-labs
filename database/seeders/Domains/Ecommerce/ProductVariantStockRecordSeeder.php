<?php

namespace Database\Seeders\Domains\Ecommerce;

use App\Models\Fixtures\Domains\Ecommerce\ProductVariantStockRecord;
use Illuminate\Database\Seeder;

final class ProductVariantStockRecordSeeder extends Seeder
{
    public function run(): void { ProductVariantStockRecord::factory()->count(3)->create(); }
}
