<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\TenantsRecord;
use Illuminate\Database\Seeder;

final class TenantsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (TenantsRecord::query()->exists()) {
            return;
        }

        TenantsRecord::factory()->count(2)->create();
    }
}
