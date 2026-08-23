<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\ApprovalStepsRecord;
use Illuminate\Database\Seeder;

final class ApprovalStepsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (ApprovalStepsRecord::query()->exists()) {
            return;
        }

        ApprovalStepsRecord::factory()->count(2)->create();
    }
}
