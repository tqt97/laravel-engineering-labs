<?php

namespace App\Models\Fixtures\Domains\Blog;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ContentModerationQueueRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_content_moderation_queue';
    protected $guarded = [];
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
