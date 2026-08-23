<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabPaymentReconciliationRecord; use Illuminate\Database\Seeder;
final class LabPaymentReconciliationRecordSeeder extends Seeder { public function run(): void { if (LabPaymentReconciliationRecord::query()->exists()) return; LabPaymentReconciliationRecord::factory()->count(2)->create(); } }
