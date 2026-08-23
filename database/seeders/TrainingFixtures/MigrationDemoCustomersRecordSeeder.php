<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\MigrationDemoCustomersRecord;
use Illuminate\Database\Seeder;

final class MigrationDemoCustomersRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (MigrationDemoCustomersRecord::query()->exists()) {
            return;
        }

        MigrationDemoCustomersRecord::factory()->count(2)->create();
    }
}
