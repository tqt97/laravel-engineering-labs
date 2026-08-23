<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabUnreadCountersRecord;
use Illuminate\Database\Seeder;

final class LabUnreadCountersRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabUnreadCountersRecord::query()->exists()) {
            return;
        }

        LabUnreadCountersRecord::factory()->count(2)->create();
    }
}
