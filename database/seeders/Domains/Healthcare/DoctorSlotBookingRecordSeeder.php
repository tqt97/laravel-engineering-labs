<?php

namespace Database\Seeders\Domains\Healthcare;

use App\Models\Fixtures\Domains\Healthcare\DoctorSlotBookingRecord;
use Illuminate\Database\Seeder;

final class DoctorSlotBookingRecordSeeder extends Seeder
{
    public function run(): void { DoctorSlotBookingRecord::factory()->count(3)->create(); }
}
