<?php

namespace App\Models\Fixtures\Domains\Blog;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Blog\ScheduledPublishingRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class ScheduledPublishingRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_scheduled_publishing';
    protected $guarded = [];
    protected static function newFactory(): Factory { return ScheduledPublishingRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
