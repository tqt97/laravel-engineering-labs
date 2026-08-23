<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabEditableRecordsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabEditableRecordsRecord extends Model
{
    /** @use HasFactory<LabEditableRecordsRecordFactory> */
    use HasFactory;

    protected $table = 'lab_editable_records';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
