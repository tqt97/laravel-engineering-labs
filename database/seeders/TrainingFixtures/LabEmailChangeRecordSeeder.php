<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabEmailChangeRecord; use Illuminate\Database\Seeder;
final class LabEmailChangeRecordSeeder extends Seeder { public function run(): void { if (LabEmailChangeRecord::query()->exists()) return; LabEmailChangeRecord::factory()->count(2)->create(); } }
