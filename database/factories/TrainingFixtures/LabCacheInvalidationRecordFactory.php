<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabCacheInvalidationRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabCacheInvalidationRecord> */ final class LabCacheInvalidationRecordFactory extends Factory { protected $model=LabCacheInvalidationRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
