<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabReadReplicaLagRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabReadReplicaLagRecord> */ final class LabReadReplicaLagRecordFactory extends Factory { protected $model=LabReadReplicaLagRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
