<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabTemporaryDownloadRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabTemporaryDownloadRecord> */ final class LabTemporaryDownloadRecordFactory extends Factory { protected $model=LabTemporaryDownloadRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
