<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabNotificationPreferenceRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabNotificationPreferenceRecord> */ final class LabNotificationPreferenceRecordFactory extends Factory { protected $model=LabNotificationPreferenceRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
