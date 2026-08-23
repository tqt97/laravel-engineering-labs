<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\RetainedRecordsRecordSeeder;
use Database\Seeders\TrainingFixtures\RetentionRunsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RetainedRecordsRecordSeeder::class,
            RetentionRunsRecordSeeder::class,
        ]);
    }
}
