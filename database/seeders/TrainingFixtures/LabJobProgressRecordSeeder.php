<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabJobProgressRecord; use Illuminate\Database\Seeder;
final class LabJobProgressRecordSeeder extends Seeder { public function run(): void { if (LabJobProgressRecord::query()->exists()) return; LabJobProgressRecord::factory()->count(2)->create(); } }
