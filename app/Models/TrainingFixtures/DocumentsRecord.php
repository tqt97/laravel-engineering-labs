<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\DocumentsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class DocumentsRecord extends Model
{
    /** @use HasFactory<DocumentsRecordFactory> */
    use HasFactory;

    protected $table = 'documents';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
