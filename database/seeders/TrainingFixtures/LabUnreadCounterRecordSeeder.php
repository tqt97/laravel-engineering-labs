<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabUnreadCounterRecord; use Illuminate\Database\Seeder;
final class LabUnreadCounterRecordSeeder extends Seeder { public function run(): void { if (LabUnreadCounterRecord::query()->exists()) return; LabUnreadCounterRecord::factory()->count(2)->create(); } }
