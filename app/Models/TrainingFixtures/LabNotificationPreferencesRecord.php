<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabNotificationPreferencesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabNotificationPreferencesRecord extends Model
{
    /** @use HasFactory<LabNotificationPreferencesRecordFactory> */
    use HasFactory;

    protected $table = 'lab_notification_preferences';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
