<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\InventoryStocksRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class InventoryStocksRecord extends Model
{
    /** @use HasFactory<InventoryStocksRecordFactory> */
    use HasFactory;

    protected $table = 'inventory_stocks';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
