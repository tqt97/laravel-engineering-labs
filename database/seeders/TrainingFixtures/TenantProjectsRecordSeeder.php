<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\TenantProjectsRecord;
use Illuminate\Database\Seeder;

final class TenantProjectsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (TenantProjectsRecord::query()->exists()) {
            return;
        }

        TenantProjectsRecord::factory()->count(2)->create();
    }
}
