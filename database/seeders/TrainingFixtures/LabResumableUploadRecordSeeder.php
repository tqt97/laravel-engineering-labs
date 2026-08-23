<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabResumableUploadRecord; use Illuminate\Database\Seeder;
final class LabResumableUploadRecordSeeder extends Seeder { public function run(): void { if (LabResumableUploadRecord::query()->exists()) return; LabResumableUploadRecord::factory()->count(2)->create(); } }
