<?php

namespace App\Models\Fixtures\Domains\Realtime;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Realtime\CollaborativeEditConflictRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class CollaborativeEditConflictRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_collaborative_edit_conflict';
    protected $guarded = [];
    protected static function newFactory(): Factory { return CollaborativeEditConflictRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
