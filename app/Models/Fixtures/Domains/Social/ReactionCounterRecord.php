<?php

namespace App\Models\Fixtures\Domains\Social;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Social\ReactionCounterRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class ReactionCounterRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_reaction_counter';
    protected $guarded = [];
    protected static function newFactory(): Factory { return ReactionCounterRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
