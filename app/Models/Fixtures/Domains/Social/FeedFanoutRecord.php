<?php

namespace App\Models\Fixtures\Domains\Social;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Social\FeedFanoutRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class FeedFanoutRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_feed_fanout';
    protected $guarded = [];
    protected static function newFactory(): Factory { return FeedFanoutRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
