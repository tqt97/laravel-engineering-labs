<?php

namespace App\Models\Labs;

use Database\Factories\Labs\NotificationPreferenceRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class NotificationPreferenceRecord extends Model
{
    /** @use HasFactory<NotificationPreferenceRecordFactory> */
    use HasFactory;

    protected $table = 'lab_notification_preferences';

    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
