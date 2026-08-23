<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabCartsRecord;
use Illuminate\Database\Seeder;

final class LabCartsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabCartsRecord::query()->exists()) {
            return;
        }

        LabCartsRecord::factory()->count(2)->create();
    }
}
