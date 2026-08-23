<?php

namespace Database\Seeders\TrainingFixtures;

use App\Models\TrainingFixtures\LabAppointmentsRecord;
use Illuminate\Database\Seeder;

final class LabAppointmentsRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (LabAppointmentsRecord::query()->exists()) {
            return;
        }

        LabAppointmentsRecord::factory()->count(2)->create();
    }
}
