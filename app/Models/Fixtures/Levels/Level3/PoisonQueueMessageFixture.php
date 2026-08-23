<?php

namespace App\Models\Fixtures\Levels\Level3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class PoisonQueueMessageFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_poison_queue_message';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level3\PoisonQueueMessageFactory { return \Database\Factories\Levels\Level3\PoisonQueueMessageFactory::new(); }
}
