<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\UserOnboardingProgressRecord;
use Illuminate\Database\Seeder;

final class UserOnboardingProgressRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (UserOnboardingProgressRecord::query()->exists()) {
            return;
        }

        UserOnboardingProgressRecord::factory()->count(2)->create();
    }
}
