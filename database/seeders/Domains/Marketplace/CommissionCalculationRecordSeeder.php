<?php

namespace Database\Seeders\Domains\Marketplace;

use App\Models\Fixtures\Domains\Marketplace\CommissionCalculationRecord;
use Illuminate\Database\Seeder;

final class CommissionCalculationRecordSeeder extends Seeder
{
    public function run(): void { CommissionCalculationRecord::factory()->count(3)->create(); }
}
