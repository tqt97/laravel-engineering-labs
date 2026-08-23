<?php

namespace Database\Seeders\Domains\Finance;

use App\Models\Fixtures\Domains\Finance\BankStatementReconciliationRecord;
use Illuminate\Database\Seeder;

final class BankStatementReconciliationRecordSeeder extends Seeder
{
    public function run(): void { BankStatementReconciliationRecord::factory()->count(3)->create(); }
}
