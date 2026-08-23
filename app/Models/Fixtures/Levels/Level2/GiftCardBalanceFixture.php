<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class GiftCardBalanceFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_gift_card_balance';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\GiftCardBalanceFactory { return \Database\Factories\Levels\Level2\GiftCardBalanceFactory::new(); }
}
