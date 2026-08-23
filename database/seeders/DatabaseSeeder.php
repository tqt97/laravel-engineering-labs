<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\NumberSequencesRecordSeeder;
use Database\Seeders\TrainingFixtures\NumberedOrdersRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            NumberSequencesRecordSeeder::class,
            NumberedOrdersRecordSeeder::class,
        ]);
    }
}
