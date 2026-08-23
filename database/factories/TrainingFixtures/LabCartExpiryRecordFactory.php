<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabCartExpiryRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabCartExpiryRecord> */ final class LabCartExpiryRecordFactory extends Factory { protected $model=LabCartExpiryRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
