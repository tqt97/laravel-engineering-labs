<?php

namespace Database\Seeders\Domains\Logistics;

use App\Models\Fixtures\Domains\Logistics\DeliverySlotCapacityRecord;
use Illuminate\Database\Seeder;

final class DeliverySlotCapacityRecordSeeder extends Seeder
{
    public function run(): void { DeliverySlotCapacityRecord::factory()->count(3)->create(); }
}
