<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\LabAppointmentsRecordSeeder;
use Database\Seeders\TrainingFixtures\LabStockItemsRecordSeeder;
use Database\Seeders\TrainingFixtures\LabIdempotencyReceiptsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LabAppointmentsRecordSeeder::class,
            LabStockItemsRecordSeeder::class,
            LabIdempotencyReceiptsRecordSeeder::class,
        ]);
    }
}
