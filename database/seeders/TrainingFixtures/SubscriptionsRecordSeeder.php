<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\SubscriptionsRecord;
use Illuminate\Database\Seeder;

final class SubscriptionsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (SubscriptionsRecord::query()->exists()) {
            return;
        }

        SubscriptionsRecord::factory()->count(2)->create();
    }
}
