<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabStockItemsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabStockItemsRecord extends Model
{
    /** @use HasFactory<LabStockItemsRecordFactory> */
    use HasFactory;

    protected $table = 'lab_stock_items';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
