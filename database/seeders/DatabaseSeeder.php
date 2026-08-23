<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\WorkflowOrdersRecordSeeder;
use Database\Seeders\TrainingFixtures\OrderTransitionsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            WorkflowOrdersRecordSeeder::class,
            OrderTransitionsRecordSeeder::class,
        ]);
    }
}
