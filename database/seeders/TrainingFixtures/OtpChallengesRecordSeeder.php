<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\OtpChallengesRecord;
use Illuminate\Database\Seeder;

final class OtpChallengesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (OtpChallengesRecord::query()->exists()) {
            return;
        }

        OtpChallengesRecord::factory()->count(2)->create();
    }
}
