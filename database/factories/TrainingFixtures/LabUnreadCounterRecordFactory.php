<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabUnreadCounterRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabUnreadCounterRecord> */ final class LabUnreadCounterRecordFactory extends Factory { protected $model=LabUnreadCounterRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
