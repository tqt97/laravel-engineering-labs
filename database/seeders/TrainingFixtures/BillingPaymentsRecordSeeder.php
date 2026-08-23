<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\BillingPaymentsRecord;
use Illuminate\Database\Seeder;

final class BillingPaymentsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (BillingPaymentsRecord::query()->exists()) {
            return;
        }

        BillingPaymentsRecord::factory()->count(2)->create();
    }
}
