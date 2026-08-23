<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\DigestBucketsRecordSeeder;
use Database\Seeders\TrainingFixtures\DigestItemsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DigestBucketsRecordSeeder::class,
            DigestItemsRecordSeeder::class,
        ]);
    }
}
