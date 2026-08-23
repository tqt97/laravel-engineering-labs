<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\BulkJobItemsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class BulkJobItemsRecord extends Model
{
    /** @use HasFactory<BulkJobItemsRecordFactory> */
    use HasFactory;

    protected $table = 'bulk_job_items';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
