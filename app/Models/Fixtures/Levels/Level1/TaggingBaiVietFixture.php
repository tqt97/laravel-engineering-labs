<?php

namespace App\Models\Fixtures\Levels\Level1;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class TaggingBaiVietFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_tagging_bai_viet';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level1\TaggingBaiVietFactory { return \Database\Factories\Levels\Level1\TaggingBaiVietFactory::new(); }
}
