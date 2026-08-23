<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabJobCancellationRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabJobCancellationRecord> */ final class LabJobCancellationRecordFactory extends Factory { protected $model=LabJobCancellationRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
