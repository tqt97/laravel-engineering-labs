<?php

namespace App\Models\Labs;

use Database\Factories\Labs\ReconciliationItemRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ReconciliationItemRecord extends Model
{
    /** @use HasFactory<ReconciliationItemRecordFactory> */
    use HasFactory;

    protected $table = 'lab_reconciliation_items';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'evidence' => 'array',
        ];
    }
}
