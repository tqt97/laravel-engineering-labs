<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabDeleteBatchesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabDeleteBatchesRecord extends Model
{
    /** @use HasFactory<LabDeleteBatchesRecordFactory> */
    use HasFactory;

    protected $table = 'lab_delete_batches';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'undo_expires_at' => 'datetime',
            'restored_at' => 'datetime',
        ];
    }
}
