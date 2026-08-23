<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\NotificationsRecord;
use Illuminate\Database\Seeder;

final class NotificationsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (NotificationsRecord::query()->exists()) {
            return;
        }

        NotificationsRecord::factory()->count(2)->create();
    }
}
