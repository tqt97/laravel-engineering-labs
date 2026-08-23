<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\RenewalAttemptsRecord;
use Illuminate\Database\Seeder;

final class RenewalAttemptsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (RenewalAttemptsRecord::query()->exists()) {
            return;
        }

        RenewalAttemptsRecord::factory()->count(2)->create();
    }
}
