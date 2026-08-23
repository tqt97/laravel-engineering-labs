<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\OrderSagasRecordSeeder;
use Database\Seeders\TrainingFixtures\SagaStepsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            OrderSagasRecordSeeder::class,
            SagaStepsRecordSeeder::class,
        ]);
    }
}
