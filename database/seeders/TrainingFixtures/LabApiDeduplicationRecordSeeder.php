<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabApiDeduplicationRecord; use Illuminate\Database\Seeder;
final class LabApiDeduplicationRecordSeeder extends Seeder { public function run(): void { if (LabApiDeduplicationRecord::query()->exists()) return; LabApiDeduplicationRecord::factory()->count(2)->create(); } }
