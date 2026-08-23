<?php

namespace App\Models\Fixtures\Levels\Level1;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class RecentlyViewedFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_recently_viewed';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level1\RecentlyViewedFactory { return \Database\Factories\Levels\Level1\RecentlyViewedFactory::new(); }
}
