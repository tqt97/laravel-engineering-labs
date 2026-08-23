<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\SoftDeleteDocumentsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class SoftDeleteDocumentsRecord extends Model
{
    /** @use HasFactory<SoftDeleteDocumentsRecordFactory> */
    use HasFactory;

    protected $table = 'soft_delete_documents';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
