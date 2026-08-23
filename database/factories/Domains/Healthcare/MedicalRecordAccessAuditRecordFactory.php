<?php

namespace Database\Factories\Domains\Healthcare;

use App\Models\Fixtures\Domains\Healthcare\MedicalRecordAccessAuditRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

final class MedicalRecordAccessAuditRecordFactory extends Factory
{
    protected $model = MedicalRecordAccessAuditRecord::class;
    public function definition(): array
    {
        return ['business_key' => fake()->unique()->uuid(), 'state' => 'pending', 'version' => 1, 'context' => ['fixture' => true], 'effective_at' => now()];
    }
}
