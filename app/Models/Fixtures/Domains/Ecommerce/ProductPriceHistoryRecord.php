<?php

namespace App\Models\Fixtures\Domains\Ecommerce;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Ecommerce\ProductPriceHistoryRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class ProductPriceHistoryRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_product_price_history';
    protected $guarded = [];
    protected static function newFactory(): Factory { return ProductPriceHistoryRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
