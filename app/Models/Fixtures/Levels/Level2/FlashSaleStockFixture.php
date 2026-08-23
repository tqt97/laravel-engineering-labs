<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class FlashSaleStockFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_flash_sale_stock';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\FlashSaleStockFactory { return \Database\Factories\Levels\Level2\FlashSaleStockFactory::new(); }
}
