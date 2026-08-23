<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\OutboxEventsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class OutboxEventsRecord extends Model
{
    /** @use HasFactory<OutboxEventsRecordFactory> */
    use HasFactory;

    protected $table = 'outbox_events';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'published_at' => 'datetime',
        ];
    }
}
