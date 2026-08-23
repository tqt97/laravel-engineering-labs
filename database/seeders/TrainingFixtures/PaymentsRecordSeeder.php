<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\PaymentsRecord;
use Illuminate\Database\Seeder;

final class PaymentsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (PaymentsRecord::query()->exists()) {
            return;
        }

        PaymentsRecord::factory()->count(2)->create();
    }
}
