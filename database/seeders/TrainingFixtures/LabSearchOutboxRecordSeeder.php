<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabSearchOutboxRecord;
use Illuminate\Database\Seeder;

final class LabSearchOutboxRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabSearchOutboxRecord::query()->exists()) {
            return;
        }

        LabSearchOutboxRecord::factory()->count(2)->create();
    }
}
