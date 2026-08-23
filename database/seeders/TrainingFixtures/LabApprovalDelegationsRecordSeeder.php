<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabApprovalDelegationsRecord;
use Illuminate\Database\Seeder;

final class LabApprovalDelegationsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabApprovalDelegationsRecord::query()->exists()) {
            return;
        }

        LabApprovalDelegationsRecord::factory()->count(2)->create();
    }
}
