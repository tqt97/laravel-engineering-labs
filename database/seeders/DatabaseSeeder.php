<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\ContentBlobsRecordSeeder;
use Database\Seeders\TrainingFixtures\BlobReferencesRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ContentBlobsRecordSeeder::class,
            BlobReferencesRecordSeeder::class,
        ]);
    }
}
