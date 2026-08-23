<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\WorkflowOrdersRecord;
use Illuminate\Database\Seeder;

final class WorkflowOrdersRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (WorkflowOrdersRecord::query()->exists()) {
            return;
        }

        WorkflowOrdersRecord::factory()->count(2)->create();
    }
}
