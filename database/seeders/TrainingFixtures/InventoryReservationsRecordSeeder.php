<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\InventoryReservationsRecord;
use Illuminate\Database\Seeder;

final class InventoryReservationsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (InventoryReservationsRecord::query()->exists()) {
            return;
        }

        InventoryReservationsRecord::factory()->count(2)->create();
    }
}
