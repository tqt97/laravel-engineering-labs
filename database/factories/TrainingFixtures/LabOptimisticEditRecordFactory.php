<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabOptimisticEditRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabOptimisticEditRecord> */ final class LabOptimisticEditRecordFactory extends Factory { protected $model=LabOptimisticEditRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
