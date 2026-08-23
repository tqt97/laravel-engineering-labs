<?php

namespace Database\Seeders\Domains\Ecommerce;

use App\Models\Fixtures\Domains\Ecommerce\CartPriceRefreshRecord;
use Illuminate\Database\Seeder;

final class CartPriceRefreshRecordSeeder extends Seeder
{
    public function run(): void { CartPriceRefreshRecord::factory()->count(3)->create(); }
}
