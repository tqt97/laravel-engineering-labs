<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\PromotionsRecordSeeder;
use Database\Seeders\TrainingFixtures\PromotionRedemptionsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PromotionsRecordSeeder::class,
            PromotionRedemptionsRecordSeeder::class,
        ]);
    }
}
