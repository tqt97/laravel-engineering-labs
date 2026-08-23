<?php

namespace App\Models\Fixtures\Domains\Media;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Media\PlaybackProgressRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class PlaybackProgressRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_playback_progress';
    protected $guarded = [];
    protected static function newFactory(): Factory { return PlaybackProgressRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
