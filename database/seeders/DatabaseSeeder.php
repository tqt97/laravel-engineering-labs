<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\SyncSourcesRecordSeeder;
use Database\Seeders\TrainingFixtures\SyncRecordsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SyncSourcesRecordSeeder::class,
            SyncRecordsRecordSeeder::class,
        ]);
    }
}
