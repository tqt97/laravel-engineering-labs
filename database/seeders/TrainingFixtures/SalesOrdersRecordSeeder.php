<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\SalesOrdersRecord;
use Illuminate\Database\Seeder;

final class SalesOrdersRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (SalesOrdersRecord::query()->exists()) {
            return;
        }

        SalesOrdersRecord::factory()->count(2)->create();
    }
}
