<?php

namespace App\Models\Fixtures\Domains\Sportsbook;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Sportsbook\LiveEventFeedOrderingRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class LiveEventFeedOrderingRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_live_event_feed_ordering';
    protected $guarded = [];
    protected static function newFactory(): Factory { return LiveEventFeedOrderingRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
