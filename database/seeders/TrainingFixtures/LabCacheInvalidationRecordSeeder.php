<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabCacheInvalidationRecord; use Illuminate\Database\Seeder;
final class LabCacheInvalidationRecordSeeder extends Seeder { public function run(): void { if (LabCacheInvalidationRecord::query()->exists()) return; LabCacheInvalidationRecord::factory()->count(2)->create(); } }
