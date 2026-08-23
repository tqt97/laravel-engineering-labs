<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\InventoryStocksRecordSeeder;
use Database\Seeders\TrainingFixtures\InventoryReservationsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            InventoryStocksRecordSeeder::class,
            InventoryReservationsRecordSeeder::class,
        ]);
    }
}
