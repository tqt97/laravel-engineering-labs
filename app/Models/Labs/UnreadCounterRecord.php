<?php

namespace App\Models\Labs;

use Database\Factories\Labs\UnreadCounterRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class UnreadCounterRecord extends Model
{
    /** @use HasFactory<UnreadCounterRecordFactory> */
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
