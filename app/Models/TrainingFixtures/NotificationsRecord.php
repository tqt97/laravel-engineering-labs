<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\NotificationsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class NotificationsRecord extends Model
{
    /** @use HasFactory<NotificationsRecordFactory> */
    use HasFactory;

    protected $table = 'notifications';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }
}
