<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class GuestCartUserCartFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_guest_cart_user_cart';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\GuestCartUserCartFactory { return \Database\Factories\Levels\Level2\GuestCartUserCartFactory::new(); }
}
