<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabEmailDeduplicationRecord; use Illuminate\Database\Seeder;
final class LabEmailDeduplicationRecordSeeder extends Seeder { public function run(): void { if (LabEmailDeduplicationRecord::query()->exists()) return; LabEmailDeduplicationRecord::factory()->count(2)->create(); } }
