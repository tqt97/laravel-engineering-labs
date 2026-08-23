<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\UserOnboardingProgressRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserOnboardingProgressRecordSeeder::class,
        ]);
    }
}
