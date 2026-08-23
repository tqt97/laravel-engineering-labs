<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabAsyncSearchIndexRecord; use Illuminate\Database\Seeder;
final class LabAsyncSearchIndexRecordSeeder extends Seeder { public function run(): void { if (LabAsyncSearchIndexRecord::query()->exists()) return; LabAsyncSearchIndexRecord::factory()->count(2)->create(); } }
