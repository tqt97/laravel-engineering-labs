<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LoyaltyPointsFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_loyalty_points';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\LoyaltyPointsFactory { return \Database\Factories\Levels\Level2\LoyaltyPointsFactory::new(); }
}
