<?php
namespace Database\Factories\TrainingFixtures;
use App\Models\TrainingFixtures\LabLoginSecurityEventsRecord; use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<LabLoginSecurityEventsRecord> */ final class LabLoginSecurityEventsRecordFactory extends Factory { protected $model=LabLoginSecurityEventsRecord::class; public function definition(): array { return [
            'principal_key' => fake()->unique()->uuid(),
            'ip_address' => fake()->word(),
            'outcome' => 'pending',
            'occurred_at' => now(),
            'correlation_id' => null,
        ]; } }
