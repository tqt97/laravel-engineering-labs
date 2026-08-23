<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\ImportJobsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ImportJobsRecord extends Model
{
    /** @use HasFactory<ImportJobsRecordFactory> */
    use HasFactory;

    protected $table = 'import_jobs';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'options' => 'array',
        ];
    }
}
