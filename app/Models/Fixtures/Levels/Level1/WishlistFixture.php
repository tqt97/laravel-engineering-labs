<?php

namespace App\Models\Fixtures\Levels\Level1;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class WishlistFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_wishlist';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level1\WishlistFactory { return \Database\Factories\Levels\Level1\WishlistFactory::new(); }
}
