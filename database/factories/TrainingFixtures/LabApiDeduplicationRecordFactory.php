<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabApiDeduplicationRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabApiDeduplicationRecord> */ final class LabApiDeduplicationRecordFactory extends Factory { protected $model=LabApiDeduplicationRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
