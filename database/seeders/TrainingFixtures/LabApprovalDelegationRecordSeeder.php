<?php
namespace Database\Seeders\TrainingFixtures;
use App\Models\TrainingFixtures\LabApprovalDelegationRecord; use Illuminate\Database\Seeder;
final class LabApprovalDelegationRecordSeeder extends Seeder { public function run(): void { if (LabApprovalDelegationRecord::query()->exists()) return; LabApprovalDelegationRecord::factory()->count(2)->create(); } }
