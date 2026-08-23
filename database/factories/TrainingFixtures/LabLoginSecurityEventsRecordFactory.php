<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\LabLoginSecurityEventsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabLoginSecurityEventsRecord> */
final class LabLoginSecurityEventsRecordFactory extends Factory
{
    protected $model = LabLoginSecurityEventsRecord::class;

    public function definition(): array
    {
        return [
            'principal_key' => '127.0.0.1',
            'ip_address' => '127.0.0.1',
            'outcome' => 'pending',
            'occurred_at' => now(),
            'correlation_id' => null,
        ];
    }
}
