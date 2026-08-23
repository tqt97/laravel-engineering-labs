<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\DocumentsRecordSeeder;
use Database\Seeders\TrainingFixtures\DocumentAccessGrantsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DocumentsRecordSeeder::class,
            DocumentAccessGrantsRecordSeeder::class,
        ]);
    }
}
