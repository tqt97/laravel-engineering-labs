<?php

namespace App\Models\Labs;

use Database\Factories\Labs\FailureStockItemRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class FailureStockItemRecord extends Model
{
    /** @use HasFactory<FailureStockItemRecordFactory> */
    use HasFactory;

    protected $table = 'lab_stock_items';

    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
