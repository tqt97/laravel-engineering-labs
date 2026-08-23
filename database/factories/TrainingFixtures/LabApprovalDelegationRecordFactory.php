<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabApprovalDelegationRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabApprovalDelegationRecord> */ final class LabApprovalDelegationRecordFactory extends Factory { protected $model=LabApprovalDelegationRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
