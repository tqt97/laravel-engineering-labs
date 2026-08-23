<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\InvoiceLinesRecord;
use Illuminate\Database\Seeder;

final class InvoiceLinesRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (InvoiceLinesRecord::query()->exists()) {
            return;
        }

        InvoiceLinesRecord::factory()->count(2)->create();
    }
}
