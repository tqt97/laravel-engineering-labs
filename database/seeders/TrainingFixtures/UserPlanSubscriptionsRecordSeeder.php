<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\UserPlanSubscriptionsRecord;
use Illuminate\Database\Seeder;

final class UserPlanSubscriptionsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (UserPlanSubscriptionsRecord::query()->exists()) {
            return;
        }

        UserPlanSubscriptionsRecord::factory()->count(2)->create();
    }
}
