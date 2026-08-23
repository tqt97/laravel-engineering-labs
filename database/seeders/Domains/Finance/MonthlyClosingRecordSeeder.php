<?php

namespace Database\Seeders\Domains\Finance;

use App\Models\Fixtures\Domains\Finance\MonthlyClosingRecord;
use Illuminate\Database\Seeder;

final class MonthlyClosingRecordSeeder extends Seeder
{
    public function run(): void { MonthlyClosingRecord::factory()->count(3)->create(); }
}
