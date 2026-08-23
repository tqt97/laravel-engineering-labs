<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabCouponConcurrencyRecord; use Illuminate\Database\Seeder;
final class LabCouponConcurrencyRecordSeeder extends Seeder { public function run(): void { if (LabCouponConcurrencyRecord::query()->exists()) return; LabCouponConcurrencyRecord::factory()->count(2)->create(); } }
