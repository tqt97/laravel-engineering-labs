<?php

namespace Database\Factories\TrainingFixtures;

use App\Models\TrainingFixtures\ApprovalRequestsRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ApprovalRequestsRecord> */
final class ApprovalRequestsRecordFactory extends Factory
{
    protected $model = ApprovalRequestsRecord::class;

    public function definition(): array
    {
        return [
            'status' => 'pending',
            'requester_id' => 1,
            'amount_minor' => 125000,
            'payload' => ['sample' => true],
        ];
    }
}
