<?php

namespace Database\Seeders\Domains\Sportsbook;

use App\Models\Fixtures\Domains\Sportsbook\OddsSnapshotRecord;
use Illuminate\Database\Seeder;

final class OddsSnapshotRecordSeeder extends Seeder
{
    public function run(): void { OddsSnapshotRecord::factory()->count(3)->create(); }
}
