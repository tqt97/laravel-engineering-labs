<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\ExportJobsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ExportJobsRecord extends Model
{
    /** @use HasFactory<ExportJobsRecordFactory> */
    use HasFactory;

    protected $table = 'export_jobs';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'criteria' => 'array',
        ];
    }
}
