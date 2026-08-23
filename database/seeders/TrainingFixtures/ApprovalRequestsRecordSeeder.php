<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\ApprovalRequestsRecord;
use Illuminate\Database\Seeder;

final class ApprovalRequestsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (ApprovalRequestsRecord::query()->exists()) {
            return;
        }

        ApprovalRequestsRecord::factory()->count(2)->create();
    }
}
