<?php

namespace App\Models\Labs;

use Database\Factories\Labs\CouponRedemptionRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class CouponRedemptionRecord extends Model
{
    /** @use HasFactory<CouponRedemptionRecordFactory> */
    use HasFactory;

    protected $table = 'lab_coupon_redemptions';

    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
