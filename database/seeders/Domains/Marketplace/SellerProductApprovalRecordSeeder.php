<?php

namespace Database\Seeders\Domains\Marketplace;

use App\Models\Fixtures\Domains\Marketplace\SellerProductApprovalRecord;
use Illuminate\Database\Seeder;

final class SellerProductApprovalRecordSeeder extends Seeder
{
    public function run(): void { SellerProductApprovalRecord::factory()->count(3)->create(); }
}
