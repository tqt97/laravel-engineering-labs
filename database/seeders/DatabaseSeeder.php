<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\UserImportsRecordSeeder;
use Database\Seeders\TrainingFixtures\UserImportRowsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserImportsRecordSeeder::class,
            UserImportRowsRecordSeeder::class,
        ]);
    }
}
