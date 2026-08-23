<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabNotificationPreferenceRecord; use Illuminate\Database\Seeder;
final class LabNotificationPreferenceRecordSeeder extends Seeder { public function run(): void { if (LabNotificationPreferenceRecord::query()->exists()) return; LabNotificationPreferenceRecord::factory()->count(2)->create(); } }
