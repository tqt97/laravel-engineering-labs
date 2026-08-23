<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabImportPreviewRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabImportPreviewRecord> */ final class LabImportPreviewRecordFactory extends Factory { protected $model=LabImportPreviewRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
