<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\CartsRecordSeeder;
use Database\Seeders\TrainingFixtures\CartItemsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CartsRecordSeeder::class,
            CartItemsRecordSeeder::class,
        ]);
    }
}
