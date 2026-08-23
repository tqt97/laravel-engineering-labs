<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabAppointmentConflictRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabAppointmentConflictRecord> */ final class LabAppointmentConflictRecordFactory extends Factory { protected $model=LabAppointmentConflictRecord::class; public function definition(): array { return [
            'business_key' => fake()->unique()->uuid(),
            'status' => 'pending',
            'version' => 0,
            'payload' => ['sample' => true],
            'expires_at' => null,
        ]; } }
