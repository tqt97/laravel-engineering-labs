<?php

namespace App\Models\Labs;

use Database\Factories\Labs\LongJobRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LongJobRecord extends Model
{
    /** @use HasFactory<LongJobRecordFactory> */
    use HasFactory;

    protected $table = 'lab_long_jobs';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'finished_at' => 'datetime',
        ];
    }
}
