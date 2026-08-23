<?php

namespace App\Models\Fixtures\Levels\Level1;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class HoSoPlusAvatarFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_ho_so_plus_avatar';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level1\HoSoPlusAvatarFactory { return \Database\Factories\Levels\Level1\HoSoPlusAvatarFactory::new(); }
}
