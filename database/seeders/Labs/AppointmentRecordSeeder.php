<?php

namespace Database\Seeders\Labs;

use App\Models\Labs\AppointmentRecord;
use Illuminate\Database\Seeder;

final class AppointmentRecordSeeder extends Seeder
{
    public function run(): void
    {
        if (AppointmentRecord::query()->exists()) {
            return;
        }

        AppointmentRecord::factory()->count(2)->create();
    }
}
