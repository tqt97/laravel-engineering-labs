<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\StockAlertStatesRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            StockAlertStatesRecordSeeder::class,
        ]);
    }
}
