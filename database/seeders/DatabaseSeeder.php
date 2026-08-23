<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\SalesOrdersRecordSeeder;
use Database\Seeders\TrainingFixtures\BillingPaymentsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SalesOrdersRecordSeeder::class,
            BillingPaymentsRecordSeeder::class,
        ]);
    }
}
