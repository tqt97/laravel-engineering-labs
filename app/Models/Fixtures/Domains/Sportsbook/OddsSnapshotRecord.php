<?php

namespace App\Models\Fixtures\Domains\Sportsbook;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Sportsbook\OddsSnapshotRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class OddsSnapshotRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_odds_snapshot';
    protected $guarded = [];
    protected static function newFactory(): Factory { return OddsSnapshotRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
