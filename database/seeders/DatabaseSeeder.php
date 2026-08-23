<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\BulkJobsRecordSeeder;
use Database\Seeders\TrainingFixtures\BulkJobItemsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BulkJobsRecordSeeder::class,
            BulkJobItemsRecordSeeder::class,
        ]);
    }
}
