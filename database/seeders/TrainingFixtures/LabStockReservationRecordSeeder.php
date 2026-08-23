<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabStockReservationRecord; use Illuminate\Database\Seeder;
final class LabStockReservationRecordSeeder extends Seeder { public function run(): void { if (LabStockReservationRecord::query()->exists()) return; LabStockReservationRecord::factory()->count(2)->create(); } }
