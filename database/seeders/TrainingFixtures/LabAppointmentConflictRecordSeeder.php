<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabAppointmentConflictRecord; use Illuminate\Database\Seeder;
final class LabAppointmentConflictRecordSeeder extends Seeder { public function run(): void { if (LabAppointmentConflictRecord::query()->exists()) return; LabAppointmentConflictRecord::factory()->count(2)->create(); } }
