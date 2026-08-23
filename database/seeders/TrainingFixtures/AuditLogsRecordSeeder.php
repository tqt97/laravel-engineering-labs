<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\AuditLogsRecord;
use Illuminate\Database\Seeder;

final class AuditLogsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (AuditLogsRecord::query()->exists()) {
            return;
        }

        AuditLogsRecord::factory()->count(2)->create();
    }
}
