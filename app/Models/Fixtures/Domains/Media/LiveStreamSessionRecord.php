<?php

namespace App\Models\Fixtures\Domains\Media;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LiveStreamSessionRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_live_stream_session';
    protected $guarded = [];
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
