<?php

namespace App\Models\Fixtures\Domains\Blog;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Blog\PostRevisionHistoryRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class PostRevisionHistoryRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_post_revision_history';
    protected $guarded = [];
    protected static function newFactory(): Factory { return PostRevisionHistoryRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
