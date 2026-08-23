<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\ContentBlobsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ContentBlobsRecord extends Model
{
    /** @use HasFactory<ContentBlobsRecordFactory> */
    use HasFactory;

    protected $table = 'content_blobs';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
