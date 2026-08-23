<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class QueuePriorityFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_queue_priority';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\QueuePriorityFactory { return \Database\Factories\Levels\Level2\QueuePriorityFactory::new(); }
}
