<?php

namespace Database\Seeders\Domains\Ecommerce;

use App\Models\Fixtures\Domains\Ecommerce\OrderSplitFulfillmentRecord;
use Illuminate\Database\Seeder;

final class OrderSplitFulfillmentRecordSeeder extends Seeder
{
    public function run(): void { OrderSplitFulfillmentRecord::factory()->count(3)->create(); }
}
