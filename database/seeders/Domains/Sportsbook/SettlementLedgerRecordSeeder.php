<?php

namespace Database\Seeders\Domains\Sportsbook;

use App\Models\Fixtures\Domains\Sportsbook\SettlementLedgerRecord;
use Illuminate\Database\Seeder;

final class SettlementLedgerRecordSeeder extends Seeder
{
    public function run(): void { SettlementLedgerRecord::factory()->count(3)->create(); }
}
