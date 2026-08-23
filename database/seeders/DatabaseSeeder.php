<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\EmailVerificationTokensRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            EmailVerificationTokensRecordSeeder::class,
        ]);
    }
}
