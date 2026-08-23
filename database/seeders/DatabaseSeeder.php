<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\ReportExportsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ReportExportsRecordSeeder::class,
        ]);
    }
}
