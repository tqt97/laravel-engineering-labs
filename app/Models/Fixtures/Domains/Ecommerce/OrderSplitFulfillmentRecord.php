<?php

namespace App\Models\Fixtures\Domains\Ecommerce;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class OrderSplitFulfillmentRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_order_split_fulfillment';
    protected $guarded = [];
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
