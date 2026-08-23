<?php

namespace App\Models\Labs;

use Database\Factories\Labs\EditableRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class EditableRecord extends Model
{
    /** @use HasFactory<EditableRecordFactory> */
    use HasFactory;

    protected $table = 'lab_editable_records';

    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
