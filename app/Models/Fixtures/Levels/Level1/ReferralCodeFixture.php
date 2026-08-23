<?php

namespace App\Models\Fixtures\Levels\Level1;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ReferralCodeFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_referral_code';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level1\ReferralCodeFactory { return \Database\Factories\Levels\Level1\ReferralCodeFactory::new(); }
}
