<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabEmailDeliveriesRecord;
use Illuminate\Database\Seeder;

final class LabEmailDeliveriesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabEmailDeliveriesRecord::query()->exists()) {
            return;
        }

        LabEmailDeliveriesRecord::factory()->count(2)->create();
    }
}
