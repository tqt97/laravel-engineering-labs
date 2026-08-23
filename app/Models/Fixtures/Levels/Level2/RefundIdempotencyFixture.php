<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class RefundIdempotencyFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_refund_idempotency';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\RefundIdempotencyFactory { return \Database\Factories\Levels\Level2\RefundIdempotencyFactory::new(); }
}
