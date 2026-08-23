<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\BlobReferencesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class BlobReferencesRecord extends Model
{
    /** @use HasFactory<BlobReferencesRecordFactory> */
    use HasFactory;

    protected $table = 'blob_references';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
