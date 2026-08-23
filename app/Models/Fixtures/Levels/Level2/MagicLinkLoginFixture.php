<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class MagicLinkLoginFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_magic_link_login';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\MagicLinkLoginFactory { return \Database\Factories\Levels\Level2\MagicLinkLoginFactory::new(); }
}
