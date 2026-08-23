<?php

namespace App\Models\Labs;

use Database\Factories\Labs\InventoryTransferRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class InventoryTransferRecord extends Model
{
    /** @use HasFactory<InventoryTransferRecordFactory> */
    use HasFactory;

    protected $table = 'lab_inventory_transfers';

    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
