<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabEmailDeduplicationRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabEmailDeduplicationRecord> */ final class LabEmailDeduplicationRecordFactory extends Factory { protected $model=LabEmailDeduplicationRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
