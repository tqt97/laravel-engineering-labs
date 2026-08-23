<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabUploadChunksRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabUploadChunksRecord extends Model
{
    /** @use HasFactory<LabUploadChunksRecordFactory> */
    use HasFactory;

    protected $table = 'lab_upload_chunks';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
