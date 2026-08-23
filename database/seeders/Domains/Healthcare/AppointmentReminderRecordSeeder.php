<?php

namespace Database\Seeders\Domains\Healthcare;

use App\Models\Fixtures\Domains\Healthcare\AppointmentReminderRecord;
use Illuminate\Database\Seeder;

final class AppointmentReminderRecordSeeder extends Seeder
{
    public function run(): void { AppointmentReminderRecord::factory()->count(3)->create(); }
}
