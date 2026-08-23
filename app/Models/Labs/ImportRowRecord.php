<?php

namespace App\Models\Labs;

use Database\Factories\Labs\ImportRowRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ImportRowRecord extends Model
{
    /** @use HasFactory<ImportRowRecordFactory> */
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
