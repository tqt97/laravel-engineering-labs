<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\SubscriptionsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class SubscriptionsRecord extends Model
{
    /** @use HasFactory<SubscriptionsRecordFactory> */
    use HasFactory;

    protected $table = 'subscriptions';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'current_period_end' => 'datetime',
        ];
    }
}
