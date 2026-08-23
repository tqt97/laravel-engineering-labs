<?php

namespace Database\Factories\Labs;

use App\Models\Labs\LoginSecurityEventRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LoginSecurityEventRecord> */
final class LoginSecurityEventRecordFactory extends Factory
{
    protected $model = LoginSecurityEventRecord::class;

    public function definition(): array
    {
        return [
            'principal_key' => fake()->unique()->uuid(),
            'ip_address' => '127.0.0.1',
            'outcome' => 'pending',
            'occurred_at' => now(),
            'correlation_id' => fake()->word(),
        ];
    }
}
