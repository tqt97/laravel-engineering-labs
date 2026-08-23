<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabImportPreviewRecord; use Illuminate\Database\Seeder;
final class LabImportPreviewRecordSeeder extends Seeder { public function run(): void { if (LabImportPreviewRecord::query()->exists()) return; LabImportPreviewRecord::factory()->count(2)->create(); } }
