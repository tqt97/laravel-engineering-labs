<?php

namespace Database\Factories\Labs;

use App\Models\Labs\ApprovalDelegationRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ApprovalDelegationRecord> */
final class ApprovalDelegationRecordFactory extends Factory
{
    protected $model = ApprovalDelegationRecord::class;

    public function definition(): array
    {
        return [
            'principal_id' => 1,
            'delegate_id' => 1,
            'starts_at' => now(),
            'ends_at' => now()->addHour(),
            'scope' => 'default',
            'active' => false,
        ];
    }
}
