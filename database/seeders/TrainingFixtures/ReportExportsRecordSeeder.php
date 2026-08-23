<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\ReportExportsRecord;
use Illuminate\Database\Seeder;

final class ReportExportsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (ReportExportsRecord::query()->exists()) {
            return;
        }

        ReportExportsRecord::factory()->count(2)->create();
    }
}
