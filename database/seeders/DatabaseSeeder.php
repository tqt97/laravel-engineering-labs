<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\NotificationsRecordSeeder;
use Database\Seeders\TrainingFixtures\NotificationDeliveriesRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            NotificationsRecordSeeder::class,
            NotificationDeliveriesRecordSeeder::class,
        ]);
    }
}
