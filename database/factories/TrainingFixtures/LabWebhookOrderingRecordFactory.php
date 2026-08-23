<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabWebhookOrderingRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabWebhookOrderingRecord> */ final class LabWebhookOrderingRecordFactory extends Factory { protected $model=LabWebhookOrderingRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
