<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class CommentModerationFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_comment_moderation';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\CommentModerationFactory { return \Database\Factories\Levels\Level2\CommentModerationFactory::new(); }
}
