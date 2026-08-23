<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class StoreCreditFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_store_credit';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\StoreCreditFactory { return \Database\Factories\Levels\Level2\StoreCreditFactory::new(); }
}
