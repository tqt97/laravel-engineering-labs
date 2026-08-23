<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabLoginSecurityEventsRecord;
use Illuminate\Database\Seeder;

final class LabLoginSecurityEventsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabLoginSecurityEventsRecord::query()->exists()) {
            return;
        }

        LabLoginSecurityEventsRecord::factory()->count(2)->create();
    }
}
