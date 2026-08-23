<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\ExportJobsRecordSeeder;
use Database\Seeders\TrainingFixtures\ExportPartsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ExportJobsRecordSeeder::class,
            ExportPartsRecordSeeder::class,
        ]);
    }
}
