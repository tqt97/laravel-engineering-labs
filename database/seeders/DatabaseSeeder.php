<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\InvoicesRecordSeeder;
use Database\Seeders\TrainingFixtures\InvoiceLinesRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            InvoicesRecordSeeder::class,
            InvoiceLinesRecordSeeder::class,
        ]);
    }
}
