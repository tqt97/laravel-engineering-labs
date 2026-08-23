<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabResumableUploadRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabResumableUploadRecord> */ final class LabResumableUploadRecordFactory extends Factory { protected $model=LabResumableUploadRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
