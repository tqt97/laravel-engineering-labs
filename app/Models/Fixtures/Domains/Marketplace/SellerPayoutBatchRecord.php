<?php

namespace App\Models\Fixtures\Domains\Marketplace;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Marketplace\SellerPayoutBatchRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class SellerPayoutBatchRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_seller_payout_batch';
    protected $guarded = [];
    protected static function newFactory(): Factory { return SellerPayoutBatchRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
