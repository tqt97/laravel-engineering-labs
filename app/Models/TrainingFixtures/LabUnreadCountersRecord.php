<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabUnreadCountersRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabUnreadCountersRecord extends Model
{
    /** @use HasFactory<LabUnreadCountersRecordFactory> */
    use HasFactory;

    protected $table = 'lab_unread_counters';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'reconciled_at' => 'datetime',
        ];
    }
}
