<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabJobProgressRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabJobProgressRecord> */ final class LabJobProgressRecordFactory extends Factory { protected $model=LabJobProgressRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
