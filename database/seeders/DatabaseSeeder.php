<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\OrdersRecordSeeder;
use Database\Seeders\TrainingFixtures\OrderItemsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            OrdersRecordSeeder::class,
            OrderItemsRecordSeeder::class,
        ]);
    }
}
