<?php

namespace Database\Seeders\Domains\Healthcare;

use App\Models\Fixtures\Domains\Healthcare\PatientConsentRecord;
use Illuminate\Database\Seeder;

final class PatientConsentRecordSeeder extends Seeder
{
    public function run(): void { PatientConsentRecord::factory()->count(3)->create(); }
}
