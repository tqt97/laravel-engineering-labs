<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabReconciliationItemsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabReconciliationItemsRecord extends Model
{
    /** @use HasFactory<LabReconciliationItemsRecordFactory> */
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
