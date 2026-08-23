<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\EventOrdersRecordSeeder;
use Database\Seeders\TrainingFixtures\OutboxEventsRecordSeeder;
use Database\Seeders\TrainingFixtures\ConsumedMessagesRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            EventOrdersRecordSeeder::class,
            OutboxEventsRecordSeeder::class,
            ConsumedMessagesRecordSeeder::class,
        ]);
    }
}
