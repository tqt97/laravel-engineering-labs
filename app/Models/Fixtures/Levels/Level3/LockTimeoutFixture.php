<?php

namespace App\Models\Fixtures\Levels\Level3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LockTimeoutFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_lock_timeout';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level3\LockTimeoutFactory { return \Database\Factories\Levels\Level3\LockTimeoutFactory::new(); }
}
