<?php

namespace Database\Seeders\Domains\Finance;

use App\Models\Fixtures\Domains\Finance\WalletLedgerRecord;
use Illuminate\Database\Seeder;

final class WalletLedgerRecordSeeder extends Seeder
{
    public function run(): void { WalletLedgerRecord::factory()->count(3)->create(); }
}
