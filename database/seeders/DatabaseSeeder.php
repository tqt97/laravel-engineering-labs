<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\SoftDeleteDocumentsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SoftDeleteDocumentsRecordSeeder::class,
        ]);
    }
}
