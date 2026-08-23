<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabStockItemsRecord;
use Illuminate\Database\Seeder;

final class LabStockItemsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabStockItemsRecord::query()->exists()) {
            return;
        }

        LabStockItemsRecord::factory()->count(2)->create();
    }
}
