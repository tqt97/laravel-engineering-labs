<?php

namespace App\Models\Fixtures\Domains\Social;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Social\FollowRelationshipRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class FollowRelationshipRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_follow_relationship';
    protected $guarded = [];
    protected static function newFactory(): Factory { return FollowRelationshipRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
