<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabNotificationPreferencesRecord;
use Illuminate\Database\Seeder;

final class LabNotificationPreferencesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabNotificationPreferencesRecord::query()->exists()) {
            return;
        }

        LabNotificationPreferencesRecord::factory()->count(2)->create();
    }
}
