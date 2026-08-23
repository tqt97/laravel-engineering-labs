<?php

namespace App\Models\Fixtures\Levels\Level3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class DeadlockReproductionFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_deadlock_reproduction';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level3\DeadlockReproductionFactory { return \Database\Factories\Levels\Level3\DeadlockReproductionFactory::new(); }
}
