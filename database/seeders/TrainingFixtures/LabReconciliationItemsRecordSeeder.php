<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabReconciliationItemsRecord;
use Illuminate\Database\Seeder;

final class LabReconciliationItemsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabReconciliationItemsRecord::query()->exists()) {
            return;
        }

        LabReconciliationItemsRecord::factory()->count(2)->create();
    }
}
