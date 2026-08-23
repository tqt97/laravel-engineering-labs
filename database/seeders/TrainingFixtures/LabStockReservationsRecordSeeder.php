<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabStockReservationsRecord;
use Illuminate\Database\Seeder;

final class LabStockReservationsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabStockReservationsRecord::query()->exists()) {
            return;
        }

        LabStockReservationsRecord::factory()->count(2)->create();
    }
}
