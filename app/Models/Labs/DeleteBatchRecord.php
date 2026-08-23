<?php

namespace App\Models\Labs;

use Database\Factories\Labs\DeleteBatchRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class DeleteBatchRecord extends Model
{
    /** @use HasFactory<DeleteBatchRecordFactory> */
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
