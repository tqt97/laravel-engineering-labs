<?php

namespace App\Models\Labs;

use Database\Factories\Labs\JobControlRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class JobControlRecord extends Model
{
    /** @use HasFactory<JobControlRecordFactory> */
    use HasFactory;

    protected $table = 'lab_job_controls';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'cancel_requested' => 'boolean',
            'cancel_requested_at' => 'datetime',
            'stopped_at' => 'datetime',
        ];
    }
}
