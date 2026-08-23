<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabTemporaryDownloadRecord; use Illuminate\Database\Seeder;
final class LabTemporaryDownloadRecordSeeder extends Seeder { public function run(): void { if (LabTemporaryDownloadRecord::query()->exists()) return; LabTemporaryDownloadRecord::factory()->count(2)->create(); } }
