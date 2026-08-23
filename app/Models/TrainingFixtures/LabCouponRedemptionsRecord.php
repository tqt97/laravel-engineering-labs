<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabCouponRedemptionsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabCouponRedemptionsRecord extends Model
{
    /** @use HasFactory<LabCouponRedemptionsRecordFactory> */
    use HasFactory;

    protected $table = 'lab_coupon_redemptions';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
