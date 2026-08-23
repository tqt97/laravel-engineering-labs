<?php

namespace Database\Seeders\Domains\Sportsbook;

use App\Models\Fixtures\Domains\Sportsbook\BetSlipValidationRecord;
use Illuminate\Database\Seeder;

final class BetSlipValidationRecordSeeder extends Seeder
{
    public function run(): void { BetSlipValidationRecord::factory()->count(3)->create(); }
}
