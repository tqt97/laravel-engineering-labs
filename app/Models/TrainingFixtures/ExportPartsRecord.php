<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\ExportPartsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ExportPartsRecord extends Model
{
    /** @use HasFactory<ExportPartsRecordFactory> */
    use HasFactory;

    protected $table = 'export_parts';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
