<?php

namespace Database\Seeders;

use Database\Seeders\TrainingFixtures\AuditLogsRecordSeeder;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AuditLogsRecordSeeder::class,
        ]);
    }
}
