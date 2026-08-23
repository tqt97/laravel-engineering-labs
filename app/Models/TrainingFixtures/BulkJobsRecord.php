<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\BulkJobsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class BulkJobsRecord extends Model
{
    /** @use HasFactory<BulkJobsRecordFactory> */
    use HasFactory;

    protected $table = 'bulk_jobs';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
