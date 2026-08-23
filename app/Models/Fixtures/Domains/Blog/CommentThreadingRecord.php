<?php

namespace App\Models\Fixtures\Domains\Blog;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Blog\CommentThreadingRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class CommentThreadingRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_comment_threading';
    protected $guarded = [];
    protected static function newFactory(): Factory { return CommentThreadingRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
