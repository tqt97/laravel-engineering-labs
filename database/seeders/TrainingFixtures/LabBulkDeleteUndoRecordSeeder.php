<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabBulkDeleteUndoRecord; use Illuminate\Database\Seeder;
final class LabBulkDeleteUndoRecordSeeder extends Seeder { public function run(): void { if (LabBulkDeleteUndoRecord::query()->exists()) return; LabBulkDeleteUndoRecord::factory()->count(2)->create(); } }
