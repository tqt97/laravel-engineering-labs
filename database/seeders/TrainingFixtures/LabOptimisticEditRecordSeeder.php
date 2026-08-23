<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabOptimisticEditRecord; use Illuminate\Database\Seeder;
final class LabOptimisticEditRecordSeeder extends Seeder { public function run(): void { if (LabOptimisticEditRecord::query()->exists()) return; LabOptimisticEditRecord::factory()->count(2)->create(); } }
