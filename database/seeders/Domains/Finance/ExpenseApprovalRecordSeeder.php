<?php

namespace Database\Seeders\Domains\Finance;

use App\Models\Fixtures\Domains\Finance\ExpenseApprovalRecord;
use Illuminate\Database\Seeder;

final class ExpenseApprovalRecordSeeder extends Seeder
{
    public function run(): void { ExpenseApprovalRecord::factory()->count(3)->create(); }
}
