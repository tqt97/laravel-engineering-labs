<?php

namespace App\Models\Fixtures\Domains\Marketplace;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class SellerProductApprovalRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_seller_product_approval';
    protected $guarded = [];
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
