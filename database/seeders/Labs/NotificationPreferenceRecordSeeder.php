<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\NotificationPreferenceRecord;
use Illuminate\Database\Seeder;

final class NotificationPreferenceRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (NotificationPreferenceRecord::query()->exists()) {
            return;
        }

        NotificationPreferenceRecord::factory()->count(2)->create();
    }
}
