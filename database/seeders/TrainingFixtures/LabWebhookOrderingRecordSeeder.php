<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabWebhookOrderingRecord; use Illuminate\Database\Seeder;
final class LabWebhookOrderingRecordSeeder extends Seeder { public function run(): void { if (LabWebhookOrderingRecord::query()->exists()) return; LabWebhookOrderingRecord::factory()->count(2)->create(); } }
