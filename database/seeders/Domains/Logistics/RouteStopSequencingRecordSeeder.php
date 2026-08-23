<?php

namespace Database\Seeders\Domains\Logistics;

use App\Models\Fixtures\Domains\Logistics\RouteStopSequencingRecord;
use Illuminate\Database\Seeder;

final class RouteStopSequencingRecordSeeder extends Seeder
{
    public function run(): void { RouteStopSequencingRecord::factory()->count(3)->create(); }
}
