<?php

namespace Database\Seeders\Domains\Marketplace;

use App\Models\Fixtures\Domains\Marketplace\SellerPayoutBatchRecord;
use Illuminate\Database\Seeder;

final class SellerPayoutBatchRecordSeeder extends Seeder
{
    public function run(): void { SellerPayoutBatchRecord::factory()->count(3)->create(); }
}
