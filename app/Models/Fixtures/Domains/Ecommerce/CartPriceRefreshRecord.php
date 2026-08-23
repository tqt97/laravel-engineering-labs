<?php

namespace App\Models\Fixtures\Domains\Ecommerce;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Ecommerce\CartPriceRefreshRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class CartPriceRefreshRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_cart_price_refresh';
    protected $guarded = [];
    protected static function newFactory(): Factory { return CartPriceRefreshRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
