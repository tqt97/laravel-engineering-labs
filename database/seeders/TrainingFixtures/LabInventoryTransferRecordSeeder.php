<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabInventoryTransferRecord; use Illuminate\Database\Seeder;
final class LabInventoryTransferRecordSeeder extends Seeder { public function run(): void { if (LabInventoryTransferRecord::query()->exists()) return; LabInventoryTransferRecord::factory()->count(2)->create(); } }
