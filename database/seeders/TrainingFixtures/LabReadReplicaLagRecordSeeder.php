<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabReadReplicaLagRecord; use Illuminate\Database\Seeder;
final class LabReadReplicaLagRecordSeeder extends Seeder { public function run(): void { if (LabReadReplicaLagRecord::query()->exists()) return; LabReadReplicaLagRecord::factory()->count(2)->create(); } }
