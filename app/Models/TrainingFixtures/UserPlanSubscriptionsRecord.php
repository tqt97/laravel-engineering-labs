<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\UserPlanSubscriptionsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class UserPlanSubscriptionsRecord extends Model
{
    /** @use HasFactory<UserPlanSubscriptionsRecordFactory> */
    use HasFactory;

    protected $table = 'user_plan_subscriptions';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }
}
