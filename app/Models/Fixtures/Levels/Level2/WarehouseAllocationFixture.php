<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class WarehouseAllocationFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_warehouse_allocation';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\WarehouseAllocationFactory { return \Database\Factories\Levels\Level2\WarehouseAllocationFactory::new(); }
}
