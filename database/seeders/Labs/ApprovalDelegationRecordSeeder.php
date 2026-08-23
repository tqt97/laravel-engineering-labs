<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\ApprovalDelegationRecord;
use Illuminate\Database\Seeder;

final class ApprovalDelegationRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (ApprovalDelegationRecord::query()->exists()) {
            return;
        }

        ApprovalDelegationRecord::factory()->count(2)->create();
    }
}
