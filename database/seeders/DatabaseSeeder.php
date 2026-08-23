<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\PlansRecordSeeder;
use Database\Seeders\TrainingFixtures\UserPlanSubscriptionsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PlansRecordSeeder::class,
            UserPlanSubscriptionsRecordSeeder::class,
        ]);
    }
}
