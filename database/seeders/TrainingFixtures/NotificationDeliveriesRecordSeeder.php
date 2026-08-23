<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\NotificationDeliveriesRecord;
use Illuminate\Database\Seeder;

final class NotificationDeliveriesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (NotificationDeliveriesRecord::query()->exists()) {
            return;
        }

        NotificationDeliveriesRecord::factory()->count(2)->create();
    }
}
