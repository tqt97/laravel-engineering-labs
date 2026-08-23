<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabCartExpiryRecord; use Illuminate\Database\Seeder;
final class LabCartExpiryRecordSeeder extends Seeder { public function run(): void { if (LabCartExpiryRecord::query()->exists()) return; LabCartExpiryRecord::factory()->count(2)->create(); } }
