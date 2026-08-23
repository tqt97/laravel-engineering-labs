<?php

namespace App\Models\Labs;

use Database\Factories\Labs\UploadChunkRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class UploadChunkRecord extends Model
{
    /** @use HasFactory<UploadChunkRecordFactory> */
    use HasFactory;

    protected $table = 'lab_upload_chunks';

    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
