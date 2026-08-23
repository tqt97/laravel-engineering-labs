<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabImportRowsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabImportRowsRecord extends Model
{
    /** @use HasFactory<LabImportRowsRecordFactory> */
    use HasFactory;

    protected $table = 'lab_import_rows';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'normalized_payload' => 'array',
            'errors' => 'array',
        ];
    }
}
