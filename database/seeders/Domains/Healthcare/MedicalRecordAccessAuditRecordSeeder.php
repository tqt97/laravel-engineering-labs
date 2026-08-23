<?php

namespace Database\Seeders\Domains\Healthcare;

use App\Models\Fixtures\Domains\Healthcare\MedicalRecordAccessAuditRecord;
use Illuminate\Database\Seeder;

final class MedicalRecordAccessAuditRecordSeeder extends Seeder
{
    public function run(): void { MedicalRecordAccessAuditRecord::factory()->count(3)->create(); }
}
