<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabJobCancellationRecord; use Illuminate\Database\Seeder;
final class LabJobCancellationRecordSeeder extends Seeder { public function run(): void { if (LabJobCancellationRecord::query()->exists()) return; LabJobCancellationRecord::factory()->count(2)->create(); } }
