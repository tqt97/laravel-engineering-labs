<?php

namespace App\Models\Fixtures\Domains\Media;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Media\LiveStreamSessionRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class LiveStreamSessionRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_live_stream_session';
    protected $guarded = [];
    protected static function newFactory(): Factory { return LiveStreamSessionRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
