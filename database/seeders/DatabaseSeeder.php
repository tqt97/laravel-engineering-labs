<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\SubscriptionsRecordSeeder;
use Database\Seeders\TrainingFixtures\RenewalAttemptsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SubscriptionsRecordSeeder::class,
            RenewalAttemptsRecordSeeder::class,
        ]);
    }
}
