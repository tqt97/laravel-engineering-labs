<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\UserSessionsRecord;
use Illuminate\Database\Seeder;

final class UserSessionsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (UserSessionsRecord::query()->exists()) {
            return;
        }

        UserSessionsRecord::factory()->count(2)->create();
    }
}
