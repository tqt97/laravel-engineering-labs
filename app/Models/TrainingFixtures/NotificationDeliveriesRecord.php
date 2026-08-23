<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\NotificationDeliveriesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class NotificationDeliveriesRecord extends Model
{
    /** @use HasFactory<NotificationDeliveriesRecordFactory> */
    use HasFactory;

    protected $table = 'notification_deliveries';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }
}
