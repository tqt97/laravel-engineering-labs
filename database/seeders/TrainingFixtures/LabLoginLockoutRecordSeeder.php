<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabLoginLockoutRecord; use Illuminate\Database\Seeder;
final class LabLoginLockoutRecordSeeder extends Seeder { public function run(): void { if (LabLoginLockoutRecord::query()->exists()) return; LabLoginLockoutRecord::factory()->count(2)->create(); } }
