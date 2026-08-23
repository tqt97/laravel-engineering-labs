<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\EmailVerificationTokensRecord;
use Illuminate\Database\Seeder;

final class EmailVerificationTokensRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (EmailVerificationTokensRecord::query()->exists()) {
            return;
        }

        EmailVerificationTokensRecord::factory()->count(2)->create();
    }
}
