<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabInventoryTransfersRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabInventoryTransfersRecord extends Model
{
    /** @use HasFactory<LabInventoryTransfersRecordFactory> */
    use HasFactory;

    protected $table = 'lab_inventory_transfers';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
