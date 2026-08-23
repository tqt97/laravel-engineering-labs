<?php

namespace App\Models\Fixtures\Levels\Level3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class SkipLockedWorkerFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_skip_locked_worker';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level3\SkipLockedWorkerFactory { return \Database\Factories\Levels\Level3\SkipLockedWorkerFactory::new(); }
}
