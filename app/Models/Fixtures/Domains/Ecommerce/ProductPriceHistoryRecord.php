<?php

namespace App\Models\Fixtures\Domains\Ecommerce;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ProductPriceHistoryRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_product_price_history';
    protected $guarded = [];
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
