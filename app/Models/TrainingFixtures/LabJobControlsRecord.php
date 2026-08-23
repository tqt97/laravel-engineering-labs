<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabJobControlsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabJobControlsRecord extends Model
{
    /** @use HasFactory<LabJobControlsRecordFactory> */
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
