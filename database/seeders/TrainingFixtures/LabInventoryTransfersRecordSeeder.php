<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabInventoryTransfersRecord;
use Illuminate\Database\Seeder;

final class LabInventoryTransfersRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabInventoryTransfersRecord::query()->exists()) {
            return;
        }

        LabInventoryTransfersRecord::factory()->count(2)->create();
    }
}
