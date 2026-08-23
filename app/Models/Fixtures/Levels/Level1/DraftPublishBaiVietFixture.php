<?php

namespace App\Models\Fixtures\Levels\Level1;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class DraftPublishBaiVietFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_draft_publish_bai_viet';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level1\DraftPublishBaiVietFactory { return \Database\Factories\Levels\Level1\DraftPublishBaiVietFactory::new(); }
}
