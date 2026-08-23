<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\StockReservationRecord;
use Illuminate\Database\Seeder;

final class StockReservationRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (StockReservationRecord::query()->exists()) {
            return;
        }

        StockReservationRecord::factory()->count(2)->create();
    }
}
