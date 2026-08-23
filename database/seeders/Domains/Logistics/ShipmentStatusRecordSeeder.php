<?php

namespace Database\Seeders\Domains\Logistics;

use App\Models\Fixtures\Domains\Logistics\ShipmentStatusRecord;
use Illuminate\Database\Seeder;

final class ShipmentStatusRecordSeeder extends Seeder
{
    public function run(): void { ShipmentStatusRecord::factory()->count(3)->create(); }
}
