<?php

namespace App\Models\Fixtures\Levels\Level3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class CompensationFailureFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_compensation_failure';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level3\CompensationFailureFactory { return \Database\Factories\Levels\Level3\CompensationFailureFactory::new(); }
}
