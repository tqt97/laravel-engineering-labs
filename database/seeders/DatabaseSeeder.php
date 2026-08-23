<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\OtpChallengesRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            OtpChallengesRecordSeeder::class,
        ]);
    }
}
