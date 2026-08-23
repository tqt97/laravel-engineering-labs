<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabLongJobsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabLongJobsRecord extends Model
{
    /** @use HasFactory<LabLongJobsRecordFactory> */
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
